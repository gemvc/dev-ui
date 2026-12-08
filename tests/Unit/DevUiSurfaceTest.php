<?php

declare(strict_types=1);

namespace Tests\Unit;

use Gemvc\Core\Assistant\GemvcAssistantController;
use Gemvc\Core\Assistant\GemvcAssistantModel;
use Gemvc\Core\Developer\DeveloperController;
use Gemvc\Core\Developer\DeveloperModel;
use Gemvc\Core\Developer\DeveloperTable;
use Gemvc\Core\Monitoring\GemvcMonitoringController;
use Gemvc\Core\Monitoring\GemvcMonitoringModel;
use Gemvc\Http\HtmlResponse;
use Gemvc\Http\JsonResponse;
use Gemvc\Http\Request;
use PHPUnit\Framework\TestCase;

final class DevUiSurfaceTest extends TestCase
{
    public function testAssistantExportRejectsEmptyTableName(): void
    {
        $model = new GemvcAssistantModel();
        $response = $model->export('', 'csv');

        $this->assertInstanceOf(HtmlResponse::class, $response);
        $captured = $this->captureHtmlResponse($response);
        $this->assertSame(400, $captured['status']);
        $this->assertStringContainsString('Table name is required', $captured['body']);
    }

    public function testAssistantExportRejectsInvalidFormat(): void
    {
        $model = new GemvcAssistantModel();
        $response = $model->export('users', 'xml');

        $this->assertInstanceOf(HtmlResponse::class, $response);
        $captured = $this->captureHtmlResponse($response);
        $this->assertSame(400, $captured['status']);
        $this->assertStringContainsString('Invalid export format', $captured['body']);
    }

    /**
     * @return array{status: int, body: string, headers: array<string, string>}
     */
    private function captureHtmlResponse(HtmlResponse $response): array
    {
        $capture = new class {
            public int $status = 0;
            public string $body = '';
            /** @var array<string, string> */
            public array $headers = [];

            public function header(string $key, string $value): void
            {
                $this->headers[$key] = $value;
            }

            public function status(int $code): void
            {
                $this->status = $code;
            }

            public function end(string $data): void
            {
                $this->body = $data;
            }
        };

        /** @phpstan-ignore argument.type */
        $response->showSwoole($capture);

        return [
            'status' => $capture->status,
            'body' => $capture->body,
            'headers' => $capture->headers,
        ];
    }

    public function testAssistantImportValidatesInputs(): void
    {
        $model = new GemvcAssistantModel();

        $emptyTable = $model->import('', 'csv', null);
        $this->assertInstanceOf(JsonResponse::class, $emptyTable);
        $this->assertSame(400, $emptyTable->response_code);

        $missingFile = $model->import('users', 'csv', null);
        $this->assertSame(400, $missingFile->response_code);

        $uploadError = $model->import('users', 'csv', [
            'error' => UPLOAD_ERR_NO_FILE,
            'tmp_name' => '',
        ]);
        $this->assertSame(400, $uploadError->response_code);

        $invalidFormat = $model->import('users', 'yaml', [
            'error' => UPLOAD_ERR_OK,
            'tmp_name' => '/tmp/fake.yaml',
        ]);
        $this->assertSame(400, $invalidFormat->response_code);
    }

    public function testMonitoringMetricsReturnSuccessEnvelopes(): void
    {
        $model = new GemvcMonitoringModel();

        $ram = $model->getRamMetrics();
        $this->assertSame(200, $ram->response_code);
        $this->assertIsArray($ram->data);
        $this->assertArrayHasKey('timestamp', $ram->data);

        $cpu = $model->getCpuMetrics();
        $this->assertSame(200, $cpu->response_code);
        $this->assertIsArray($cpu->data);
        $this->assertArrayHasKey('cores', $cpu->data);
        $this->assertArrayHasKey('timestamp', $cpu->data);

        $net = $model->getNetworkMetrics();
        $this->assertSame(200, $net->response_code);
        $this->assertIsArray($net->data);
        $this->assertArrayHasKey('timestamp', $net->data);
    }

    public function testControllersInstantiateWithRequest(): void
    {
        $request = new Request();

        $this->assertInstanceOf(DeveloperController::class, new DeveloperController($request));
        $this->assertInstanceOf(GemvcAssistantController::class, new GemvcAssistantController($request));
        $this->assertInstanceOf(GemvcMonitoringController::class, new GemvcMonitoringController($request));
        $this->assertInstanceOf(DeveloperModel::class, new DeveloperModel());
        $this->assertInstanceOf(DeveloperTable::class, new DeveloperTable());
    }
}
