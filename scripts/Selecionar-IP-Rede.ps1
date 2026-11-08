param([Parameter(Mandatory = $true)][string]$OutputPath)
$ErrorActionPreference = 'Stop'
try {
    $addresses = @()
    # Adaptadores físicos ativos: evita escolher VPN, Docker e interfaces virtuais.
    $adapters = @(Get-NetAdapter -Physical | Where-Object { $_.Status -eq 'Up' } | Sort-Object InterfaceIndex)
    foreach ($adapter in $adapters) {
        foreach ($address in @(Get-NetIPAddress -InterfaceIndex $adapter.InterfaceIndex -AddressFamily IPv4 -ErrorAction SilentlyContinue)) {
            if ($address.AddressState -eq 'Preferred' -and $address.IPAddress -notlike '169.254.*' -and $address.IPAddress -ne '127.0.0.1') {
                $addresses += [PSCustomObject]@{ Name = $adapter.Name; IP = $address.IPAddress; Description = $adapter.InterfaceDescription }
            }
        }
    }
    if ($addresses.Count -eq 0) { throw 'Nenhum IPv4 ativo de Wi-Fi/Ethernet encontrado. Conecte o adaptador e tente novamente.' }
    Write-Host ''
    Write-Host 'Enderecos disponiveis neste computador:'
    for ($i = 0; $i -lt $addresses.Count; $i++) {
        Write-Host ('[{0}] {1} - {2} ({3})' -f ($i + 1), $addresses[$i].Name, $addresses[$i].IP, $addresses[$i].Description)
    }
    do {
        $answer = Read-Host 'Selecione o numero do adaptador que sera usado pelos jogadores'
        $choiceIndex = 0
        $valid = [int]::TryParse($answer, [ref]$choiceIndex) -and $choiceIndex -ge 1 -and $choiceIndex -le $addresses.Count
        if (-not $valid) { Write-Host 'Opcao invalida. Digite um dos numeros da lista.' }
    } until ($valid)
    $selected = $addresses[$choiceIndex - 1].IP
    $parsed = $null
    if (-not [System.Net.IPAddress]::TryParse($selected, [ref]$parsed) -or $parsed.AddressFamily -ne [System.Net.Sockets.AddressFamily]::InterNetwork) {
        throw 'O adaptador selecionado nao tem um IPv4 valido.'
    }
    [System.IO.File]::WriteAllText($OutputPath, $selected, [System.Text.UTF8Encoding]::new($false))
    Write-Host ('IP escolhido: ' + $selected)
    exit 0
} catch {
    Write-Host ('Falha ao selecionar o IP: ' + $_.Exception.Message) -ForegroundColor Red
    exit 1
}
