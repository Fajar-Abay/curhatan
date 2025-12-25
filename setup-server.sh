#!/bin/bash

# SMKN 2 Connect - Auto Server Setup Script
# Supported: Debian/Ubuntu, RedHat/CentOS/Fedora, Arch Linux

set -e

GREEN='\033[0;32m'
BLUE='\033[0;34m'
RED='\033[0;31m'
NC='\033[0m'

echo -e "${BLUE}===============================================${NC}"
echo -e "${BLUE}   Safa Technology - Server Auto Setup Kit     ${NC}"
echo -e "${BLUE}===============================================${NC}"

# Detect OS
if [ -f /etc/os-release ]; then
    . /etc/os-release
    OS=$ID
else
    echo -e "${RED}Gagal mendeteksi OS.${NC}"
    exit 1
fi

echo -e "${GREEN}Mendeteksi OS: $OS${NC}"

# 1. Install Docker based on OS
case "$OS" in
    ubuntu|debian)
        echo -e "${BLUE}Menginstall Docker untuk Debian/Ubuntu...${NC}"
        sudo apt-get update
        sudo apt-get install -y ca-certificates curl gnupg
        sudo install -m 0755 -d /etc/apt/keyrings
        curl -fsSL https://download.docker.com/linux/$OS/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
        sudo chmod a+r /etc/apt/keyrings/docker.gpg
        echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/$OS $VERSION_CODENAME stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
        sudo apt-get update
        sudo apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
        ;;
    centos|rhel|fedora)
        echo -e "${BLUE}Menginstall Docker untuk RedHat/CentOS...${NC}"
        sudo yum install -y yum-utils
        sudo yum-config-manager --add-repo https://download.docker.com/linux/centos/docker-ce.repo
        sudo yum install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
        sudo systemctl start docker
        sudo systemctl enable docker
        ;;
    arch)
        echo -e "${BLUE}Menginstall Docker untuk Arch Linux...${NC}"
        sudo pacman -Syu --noconfirm
        sudo pacman -S --noconfirm docker docker-compose
        sudo systemctl start docker
        sudo systemctl enable docker
        ;;
    *)
        echo -e "${RED}OS tidak didukung oleh script ini.${NC}"
        exit 1
        ;;
esac

# 2. Check Docker Compose
if docker compose version > /dev/null 2>&1; then
    echo -e "${GREEN}Docker Compose berhasil terinstall.${NC}"
else
    echo -e "${RED}Docker Compose tidak ditemukan.${NC}"
    exit 1
fi

# 3. Environment Setup
if [ ! -f .env ]; then
    echo -e "${BLUE}Membuat file .env dari .env.example...${NC}"
    cp .env.example .env
    echo -e "${GREEN}.env telah dibuat. Silakan edit jika perlu.${NC}"
fi

# 4. Build and Run Containers
echo -e "${BLUE}Membangun kontainer Docker...${NC}"
docker compose up -d --build

echo -e "${BLUE}Menjalankan optimasi Laravel...${NC}"
docker compose exec app composer install
docker compose exec app php artisan key:generate || true
docker compose exec app php artisan migrate --force
docker compose exec app php artisan storage:link

echo -e "${GREEN}===============================================${NC}"
echo -e "${GREEN}      Setup Selesai! Aplikasi Berjalan.        ${NC}"
echo -e "${GREEN}   Akses melalui port 80 di IP Server Anda.    ${NC}"
echo -e "${GREEN}===============================================${NC}"
