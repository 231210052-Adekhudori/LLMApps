# SSH Tunnel dan Instalasi Ollama

## Di VPS
    curl -fsSL https://ollama.com/install.sh | sh
    ollama pull qwen2.5-coder:7b
    ollama pull llama3.2:3b

## Di laptop staf (port lokal 11435 ke remote 11434)
    ssh -N -L 11435:127.0.0.1:11434 -o ServerAliveInterval=60 user@IP_VPS

## Uji
    curl.exe http://127.0.0.1:11435/api/tags

## Catatan
Bukti eksekusi memakai simulasi SSH tunnel ke localhost (tanpa VPS):
    ssh -N -L 11435:127.0.0.1:11434 -o ServerAliveInterval=60 jogja@localhost
