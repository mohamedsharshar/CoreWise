<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Exception\ProcessTimedOutException;
use Symfony\Component\Process\Process;

class CodeExecutionService
{
    private const DEFAULT_TIMEOUT = 12;
    private const DOTNET_TIMEOUT = 20;

    public function execute(string $language, string $code): array
    {
        $language = $this->normalizeLanguage($language);
        $workspace = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . 'hr-genie-code-execution'
            . DIRECTORY_SEPARATOR . Str::uuid();

        File::ensureDirectoryExists($workspace);

        try {
            return match ($language) {
                'javascript' => $this->executeSingleFile(
                    $workspace,
                    'main.js',
                    $code,
                    ['node', 'main.js'],
                    $language,
                ),
                'php' => $this->executeSingleFile(
                    $workspace,
                    'main.php',
                    $code,
                    ['php', 'main.php'],
                    $language,
                ),
                'python' => $this->executeSingleFile(
                    $workspace,
                    'main.py',
                    $code,
                    ['python', '-u', 'main.py'],
                    $language,
                ),
                'java' => $this->executeJava($workspace, $code),
                'csharp' => $this->executeCSharp($workspace, $code),
                default => throw new RuntimeException('Execution is not available for this language yet.'),
            };
        } finally {
            File::deleteDirectory($workspace);
        }
    }

    private function normalizeLanguage(string $language): string
    {
        return match (strtolower(trim($language))) {
            'js', 'javascript', 'node' => 'javascript',
            'php' => 'php',
            'py', 'python' => 'python',
            'java' => 'java',
            'cs', 'csharp', 'c#' => 'csharp',
            default => strtolower(trim($language)),
        };
    }

    private function executeSingleFile(
        string $workspace,
        string $filename,
        string $code,
        array $command,
        string $language
    ): array {
        File::put($workspace . DIRECTORY_SEPARATOR . $filename, $code);

        $process = new Process($command, $workspace);
        $process->setTimeout(self::DEFAULT_TIMEOUT);

        return $this->runProcess($process, $language, 'run');
    }

    private function executeJava(string $workspace, string $code): array
    {
        File::put($workspace . DIRECTORY_SEPARATOR . 'Main.java', $code);

        $compile = new Process(['javac', 'Main.java'], $workspace);
        $compile->setTimeout(self::DEFAULT_TIMEOUT);

        $compileResult = $this->runProcess($compile, 'java', 'compile');
        if ($compileResult['exit_code'] !== 0) {
            return $compileResult;
        }

        $run = new Process(['java', '-cp', '.', 'Main'], $workspace);
        $run->setTimeout(self::DEFAULT_TIMEOUT);

        return $this->runProcess($run, 'java', 'run');
    }

    private function executeCSharp(string $workspace, string $code): array
    {
        File::put($workspace . DIRECTORY_SEPARATOR . 'Program.cs', $code);
        File::put(
            $workspace . DIRECTORY_SEPARATOR . 'Runner.csproj',
            <<<'XML'
<Project Sdk="Microsoft.NET.Sdk">
  <PropertyGroup>
    <OutputType>Exe</OutputType>
    <TargetFramework>net8.0</TargetFramework>
    <ImplicitUsings>enable</ImplicitUsings>
    <Nullable>enable</Nullable>
  </PropertyGroup>
</Project>
XML
        );

        $run = new Process(
            ['dotnet', 'run', '--project', 'Runner.csproj', '--configuration', 'Release', '--nologo'],
            $workspace
        );
        $run->setTimeout(self::DOTNET_TIMEOUT);
        $run->setEnv([
            'DOTNET_SKIP_FIRST_TIME_EXPERIENCE' => '1',
            'DOTNET_CLI_TELEMETRY_OPTOUT' => '1',
            'DOTNET_NOLOGO' => '1',
            'DOTNET_CLI_HOME' => $workspace,
        ]);

        return $this->runProcess($run, 'csharp', 'run');
    }

    private function runProcess(Process $process, string $language, string $phase): array
    {
        try {
            $process->run();
        } catch (ProcessTimedOutException $exception) {
            return [
                'language' => $language,
                'phase' => $phase,
                'output' => '',
                'stderr' => 'Execution timed out.',
                'exit_code' => 124,
            ];
        } catch (\Throwable $exception) {
            throw new RuntimeException($exception->getMessage(), (int) $exception->getCode(), $exception);
        }

        return [
            'language' => $language,
            'phase' => $phase,
            'output' => trim($process->getOutput()),
            'stderr' => trim($process->getErrorOutput()),
            'exit_code' => $process->getExitCode() ?? 1,
        ];
    }
}
