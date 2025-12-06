<#
run_worker.ps1

PowerShell wrapper to run the PHP conversion worker persistently on Windows.

Usage examples:
  # Run once (useful for testing)
  .\run_worker.ps1 -Once -UsdCmd 'C:/tools/usdzconvert/usdzconvert.exe {input} {output}'

  # Run continuously (restarts worker if it exits)
  .\run_worker.ps1 -UsdCmd 'C:/tools/usdzconvert/usdzconvert.exe {input} {output}'

When used with Task Scheduler, configure the scheduled task to execute this script.
#>

param(
    [switch]$Once,
    [string]$UsdCmd
)

Set-StrictMode -Version Latest

$scriptDir = Split-Path -Parent $MyInvocation.MyCommand.Definition
$phpExe = 'C:\xampp\php\php.exe'
$workerScript = Join-Path $scriptDir 'conversion_worker.php'

if ($UsdCmd) {
    Write-Host "Setting USDZ_CMD for this process: $UsdCmd"
    $env:USDZ_CMD = $UsdCmd
} elseif (-not $env:USDZ_CMD) {
    Write-Warning "USDZ_CMD is not set in the environment. The worker will try to auto-detect 'usdzconvert' in PATH."
}

# Ensure logs directory exists
$logDir = Join-Path $scriptDir '..\logs'
if (-not (Test-Path $logDir)) { New-Item -ItemType Directory -Path $logDir | Out-Null }
$logFile = Join-Path $logDir ("worker_$(Get-Date -Format yyyyMMdd).log")

function Run-WorkerOnce {
    Write-Host "Starting worker (one-shot) via $phpExe $workerScript --once"
    & $phpExe $workerScript --once 2>&1 | Tee-Object -FilePath $logFile -Append
    return $LASTEXITCODE
}

function Run-WorkerLoop {
    while ($true) {
        Write-Host "Starting worker: $phpExe $workerScript"
        & $phpExe $workerScript 2>&1 | Tee-Object -FilePath $logFile -Append
        $exit = $LASTEXITCODE
        Write-Warning "Worker exited with code $exit. Restarting in 5 seconds..."
        Start-Sleep -Seconds 5
    }
}

try {
    if ($Once) {
        $ec = Run-WorkerOnce
        if ($ec -ne 0) { Write-Warning "Worker exited with code $ec" }
        exit $ec
    } else {
        Run-WorkerLoop
    }
} catch {
    Write-Error "run_worker.ps1 failed: $_"
    exit 2
}
