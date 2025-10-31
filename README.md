# SQLite Manager

Um moderno e elegante gerenciador de bancos de dados SQLite com interface web, construído com Laravel e Bootstrap 5.

## ✨ Características

- 🗄️ **Gerenciamento completo de SQLite**: Conecte, visualize e gerencie múltiplos bancos de dados
- 📊 **Interface moderna**: Design intuitivo similar ao phpMyAdmin
- 🔍 **Navegação avançada**: Browse, estrutura, inserção, edição e exclusão de dados
- 📤 **Import/Export**: Suporte a CSV e SQL
- 🔒 **Execução segura**: Query SQL com histórico e validação
- 📱 **Responsivo**: Funciona perfeitamente em desktop e mobile
- 🐳 **Container-ready**: Suporte completo a Docker

## 🚀 Instalação Rápida

### Opção 1: Docker (Recomendado)

```bash
# Clone o repositório
git clone <seu-repo>
cd sqlite-manager

# Inicie com Docker Compose
docker-compose up -d

# Acesse: http://localhost:8080
```

### Opção 2: Instalação Local

#### Linux/macOS:
```bash
# Execute o instalador automático
chmod +x install.sh
./install.sh

# Inicie o servidor
php artisan serve
```

#### Windows:
```cmd
REM Execute o instalador automático
install.bat

REM Inicie o servidor
php artisan serve
```

## 🏗️ Arquitetura de Deploy

### 1. **Desenvolvimento Local**
```bash
composer install
php artisan serve
```

### 2. **Produção com Docker**
```bash
docker-compose -f docker-compose.prod.yml up -d
```

### 3. **Deploy em Servidor Web**
```bash
# Apache/Nginx + PHP-FPM
# Configure o virtual host apontando para /public
```

### 4. **Plataformas Cloud**

#### Heroku:
```bash
# Adicione Procfile
echo "web: vendor/bin/heroku-php-apache2 public/" > Procfile
```

#### DigitalOcean App Platform:
- Conecte o repositório Git
- Configure como app PHP
- Defina variáveis de ambiente

#### Railway/Vercel:
- Deploy direto do GitHub
- Configuração automática

## 📋 Requisitos

- **PHP**: 8.1 ou superior
- **Composer**: Latest
- **SQLite3**: Para desenvolvimento local
- **Docker**: Para containerização (opcional)

## 🔧 Configuração

### Variáveis de Ambiente (.env)
```env
APP_NAME=SQLiteManager
APP_ENV=production
APP_KEY=your-app-key
APP_DEBUG=false

# Database (SQLite por padrão)
DB_CONNECTION=sqlite
```

### Permissões
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

## 🌐 Uso

1. **Conectar**: Arraste ou selecione um arquivo `.db`
2. **Explorar**: Visualize todas as tabelas disponíveis
3. **Gerenciar**: Browse, edit, insert, delete registros
4. **Executar SQL**: Use o editor SQL com histórico
5. **Import/Export**: Trabalhe com CSV e SQL

## 🏢 Distribuição Empresarial

### Opção A: SaaS (Software as a Service)
- Deploy na nuvem (AWS, DigitalOcean, etc.)
- Acesso via domínio personalizado
- Autenticação de usuários
- Backup automático

### Opção B: Auto-hospedado
- Docker container para fácil instalação
- Documentação completa de setup
- Suporte a múltiplos tenants

### Opção C: Desktop Application
- Usando Laravel Octane + FrankenPHP
- Electron wrapper
- Instalador executável

## 🤝 Contribuição

1. Fork o projeto
2. Crie uma branch (`git checkout -b feature/nova-funcionalidade`)
3. Commit suas mudanças (`git commit -am 'Adiciona nova funcionalidade'`)
4. Push para a branch (`git push origin feature/nova-funcionalidade`)
5. Abra um Pull Request

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para detalhes.

## 🆘 Suporte

- 📧 **Email**: seu-email@exemplo.com
- 💬 **Issues**: [GitHub Issues](https://github.com/seu-usuario/sqlite-manager/issues)
- 📖 **Documentação**: [Wiki](https://github.com/seu-usuario/sqlite-manager/wiki)

---

**Feito com ❤️ usando Laravel & Bootstrap**

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
