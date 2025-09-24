# 🌪️ openChaos

*[English](#english) | [Português](#português)*

---

## Português

### 📋 Sobre o Projeto

OpenChaos é uma plataforma open-source de **Chaos Engineering** que permite a desenvolvedores simular falhas controladas em sistemas distribuídos para testar e melhorar a resiliência de suas aplicações.

### 🚀 Funcionalidades

#### 🎯 Tipos de Chaos Implementados
- **Kill Container**: Mata containers aleatórios para testar recuperação
- **Network Delay**: Adiciona latência na rede para simular problemas de conectividade
- **CPU Stress**: Consome recursos de CPU para testar comportamento sob carga
- **Memory Stress**: Consome memória do sistema para testar limites
- **Disk Fill**: Preenche disco para simular problemas de armazenamento

#### 🛠️ Stack Tecnológica
- **Backend**: PHP 8.2 + Lumen Framework
- **Containerização**: Docker + Docker Compose
- **Proxy**: Nginx
- **Bancos de Dados**: PostgreSQL, Redis, MongoDB
- **Message Broker**: RabbitMQ
- **Monitoramento**: Prometheus + Grafana

### 📦 Arquitetura

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│     Nginx       │────│ Painel Controle │────│   PostgreSQL    │
│   (Proxy)       │    │   (PHP/Lumen)   │    │   (Database)    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                                │
                                ├── Redis (Cache)
                                ├── RabbitMQ (Queue)
                                ├── MongoDB (Logs)
                                └── Prometheus (Metrics)
                                         │
                                    Grafana (Dashboard)
```

### 🔧 Instalação e Uso

#### Pré-requisitos
- Docker
- Docker Compose
- Git

#### Passos de Instalação

1. **Clone o repositório**
```bash
git clone https://github.com/nego1993/openChaos.git
cd openChaos
```

2. **Configure as variáveis de ambiente**
```bash
cp .env.example .env
# Edite o arquivo .env conforme necessário
```

3. **Inicie os serviços**
```bash
docker-compose up -d
```

4. **Acesse a aplicação**
- Painel de Controle: http://julio.localhost
- Grafana: http://localhost:3000 (admin/admin)
- Prometheus: http://localhost:9090
- RabbitMQ: http://localhost:15672 (admin/admin)

### 📡 API Endpoints

#### Iniciar Chaos
```http
POST /api/iniciar-caos
Content-Type: application/json

{
  "type": "kill-container",
  "duration": 60,
  "target": "random"
}
```

#### Status do Chaos
```http
GET /api/status-caos?chaos_id=chaos_12345
```

#### Listar Tipos de Chaos
```http
GET /api/tipos-caos
```

#### Health Check
```http
GET /api/health
```

### 🐳 Serviços Docker

| Serviço | Porta | Descrição |
|---------|-------|-----------|
| nginx | 80 | Proxy reverso |
| painel-controle | 9000 | API PHP/Lumen |
| pgsql_db | 5433 | PostgreSQL |
| redis | 6379 | Cache |
| rabbitmq | 5672, 15672 | Message Broker |
| mongodb | 27017 | Logs |
| prometheus | 9090 | Métricas |
| grafana | 3000 | Dashboard |

### 🔍 Monitoramento

O sistema inclui monitoramento completo com:
- **Prometheus**: Coleta de métricas dos serviços
- **Grafana**: Dashboards visuais para análise
- **Health Checks**: Verificação de status dos serviços

### 🤝 Contribuição

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/nova-funcionalidade`)
3. Commit suas mudanças (`git commit -am 'Adiciona nova funcionalidade'`)
4. Push para a branch (`git push origin feature/nova-funcionalidade`)
5. Abra um Pull Request

### 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

---

## English

### 📋 About the Project

OpenChaos is an open-source **Chaos Engineering** platform that allows developers to simulate controlled failures in distributed systems to test and improve application resilience.

### 🚀 Features

#### 🎯 Implemented Chaos Types
- **Kill Container**: Kills random containers to test recovery
- **Network Delay**: Adds network latency to simulate connectivity issues
- **CPU Stress**: Consumes CPU resources to test behavior under load
- **Memory Stress**: Consumes system memory to test limits
- **Disk Fill**: Fills disk space to simulate storage issues

#### 🛠️ Tech Stack
- **Backend**: PHP 8.2 + Lumen Framework
- **Containerization**: Docker + Docker Compose
- **Proxy**: Nginx
- **Databases**: PostgreSQL, Redis, MongoDB
- **Message Broker**: RabbitMQ
- **Monitoring**: Prometheus + Grafana

### 📦 Architecture

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│     Nginx       │────│ Control Panel   │────│   PostgreSQL    │
│   (Proxy)       │    │   (PHP/Lumen)   │    │   (Database)    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
                                │
                                ├── Redis (Cache)
                                ├── RabbitMQ (Queue)
                                ├── MongoDB (Logs)
                                └── Prometheus (Metrics)
                                         │
                                    Grafana (Dashboard)
```

### 🔧 Installation and Usage

#### Prerequisites
- Docker
- Docker Compose
- Git

#### Installation Steps

1. **Clone the repository**
```bash
git clone https://github.com/nego1993/openChaos.git
cd openChaos
```

2. **Configure environment variables**
```bash
cp .env.example .env
# Edit the .env file as needed
```

3. **Start services**
```bash
docker-compose up -d
```

4. **Access the application**
- Control Panel: http://julio.localhost
- Grafana: http://localhost:3000 (admin/admin)
- Prometheus: http://localhost:9090
- RabbitMQ: http://localhost:15672 (admin/admin)

### 📡 API Endpoints

#### Start Chaos
```http
POST /api/iniciar-caos
Content-Type: application/json

{
  "type": "kill-container",
  "duration": 60,
  "target": "random"
}
```

#### Chaos Status
```http
GET /api/status-caos?chaos_id=chaos_12345
```

#### List Chaos Types
```http
GET /api/tipos-caos
```

#### Health Check
```http
GET /api/health
```

### 🐳 Docker Services

| Service | Port | Description |
|---------|------|------------|
| nginx | 80 | Reverse proxy |
| painel-controle | 9000 | PHP/Lumen API |
| pgsql_db | 5433 | PostgreSQL |
| redis | 6379 | Cache |
| rabbitmq | 5672, 15672 | Message Broker |
| mongodb | 27017 | Logs |
| prometheus | 9090 | Metrics |
| grafana | 3000 | Dashboard |

### 🔍 Monitoring

The system includes complete monitoring with:
- **Prometheus**: Service metrics collection
- **Grafana**: Visual dashboards for analysis
- **Health Checks**: Service status verification

### 🤝 Contributing

1. Fork the project
2. Create a feature branch (`git checkout -b feature/new-feature`)
3. Commit your changes (`git commit -am 'Add new feature'`)
4. Push to the branch (`git push origin feature/new-feature`)
5. Open a Pull Request

### 📄 License

This project is under the MIT license. See the [LICENSE](LICENSE) file for more details.