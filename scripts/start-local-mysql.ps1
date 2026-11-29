param(
    [string]$MySqlBaseDirectory = 'C:\laragon\bin\mysql\mysql-8.0.30-winx64',
    [int]$Port = 3307
)

$ErrorActionPreference = 'Stop'
$projectDirectory = Split-Path -Parent $PSScriptRoot
$dataDirectory = Join-Path $projectDirectory '.local\mysql-data'
$serverBinary = Join-Path $MySqlBaseDirectory 'bin\mysqld.exe'

if (!(Test-Path -LiteralPath $serverBinary) -or !(Test-Path -LiteralPath (Join-Path $dataDirectory 'auto.cnf'))) {
    throw 'Server binary or initialized local data directory missing. See README for standard MySQL setup.'
}

$pidFile = Join-Path $projectDirectory '.local\mysql.pid'
if (Test-Path -LiteralPath $pidFile) {
    $savedProcessId = [int](Get-Content -LiteralPath $pidFile -Raw).Trim()
    $existingServer = Get-Process -Id $savedProcessId -ErrorAction SilentlyContinue
    if ($existingServer -and $existingServer.ProcessName -eq 'mysqld') {
        Write-Output "Local MySQL process $savedProcessId already exists. No additional server was started."
        return
    }
}

# Socket checks work without the permissions required by Get-NetTCPConnection.
$portProbe = New-Object System.Net.Sockets.TcpClient
try {
    $portProbe.Connect('127.0.0.1', $Port)
    Write-Output "Port $Port already has a listener. No additional server was started."
    return
} catch [System.Net.Sockets.SocketException] {
    if ($_.Exception.NativeErrorCode -ne 10061) { throw }
} finally {
    $portProbe.Dispose()
}

$serverArguments = @(
    '--no-defaults',
    ('--basedir="{0}"' -f $MySqlBaseDirectory),
    ('--datadir="{0}"' -f $dataDirectory),
    "--port=$Port",
    '--bind-address=127.0.0.1',
    '--mysqlx=0',
    ('--log-error="{0}"' -f (Join-Path $projectDirectory '.local\mysql-error.log')),
    ('--pid-file="{0}"' -f (Join-Path $projectDirectory '.local\mysql.pid'))
)

$serverProcess = Start-Process -FilePath $serverBinary -ArgumentList $serverArguments -WindowStyle Hidden -PassThru
Write-Output "Started local MySQL process $($serverProcess.Id) on 127.0.0.1:$Port. Check .local/mysql-error.log for readiness."
