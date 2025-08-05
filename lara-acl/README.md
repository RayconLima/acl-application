# Sistema de Controle de Acesso (ACL) com Laravel

Este é um projeto de exemplo que demonstra como implementar um sistema de Controle de Acesso (ACL) utilizando o framework Laravel. 
O Laravel é um framework PHP moderno e poderoso que simplifica o desenvolvimento de aplicativos web, incluindo recursos avançados para gerenciamento de autorização e autenticação.

## Visão Geral

O objetivo deste projeto é fornecer uma estrutura básica para a implementação de um sistema de controle de acesso em uma aplicação Laravel. A implementação aborda os seguintes aspectos:

- Definição de permissões que representam as ações permitidas em diferentes partes da aplicação.
- Associação direta de permissões aos usuários para controlar o acesso individualmente.
- Verificação de acesso em rotas e recursos com base nas permissões atribuídas aos usuários.

Neste projeto, o foco está na flexibilidade e simplicidade, permitindo que cada usuário tenha permissões específicas sem a necessidade de papéis intermediários. Isso simplifica a gestão de autorização, especialmente em aplicações com uma estrutura de controle de acesso mais direta.

Certifique-se de entender como atribuir e gerenciar permissões para cada usuário, garantindo que apenas as ações apropriadas estejam disponíveis para cada caso de uso na sua aplicação.

## Pré-requisitos

Antes de começar a usar este projeto, é necessário ter o seguinte configurado em seu ambiente de desenvolvimento:

- PHP (versão 7.4 ou superior)
- Composer
- Laravel (versão 8.x)
- Banco de dados MySQL
- Docker
- Docker-Compose

## Instalação

Siga as etapas abaixo para configurar o projeto em seu ambiente local:

1. Clone este repositório para sua máquina local:

```
git clone https://github.com/RayconBatista/acl-application.git
```

2. Navegue até o diretório do projeto:

```
cd sistema-acl-laravel/lara-acl
```

3. Crie um arquivo `.env` na raiz do projeto e configure-o com as informações do seu ambiente, incluindo as credenciais do banco de dados. 

4. Inicie o servidor de desenvolvimento com os containers do docker. usando o comando pela primeira vez
```
docker-compose up -d
```

5. Acesse o container da aplicação laravel
```
docker-compose exec app bash
```

### Dentro do container
6. Instale as dependências do Composer com o comando:

```
composer install
```

5. Gere a chave de aplicativo Laravel:

```
php artisan key:generate
```
6. Execute as migrações do banco de dados para criar as tabelas necessárias:

```
php artisan migrate
```

7. Se necessário, execute os *seeders* para preencher o banco de dados com dados de exemplo:

```
php artisan db:seed
```


O projeto estará acessível em `http://localhost:8888`.

## Uso

Este projeto fornece uma estrutura básica para implementação de controle de acesso. Alguns dos principais conceitos abordados incluem:

- Definição de papéis de usuário, como administrador, usuário padrão, etc.
- Associação de permissões aos papéis.
- Verificação de acesso em rotas e recursos com o uso do middleware `can`.

Consulte a documentação do Laravel para obter informações detalhadas sobre como implementar e personalizar o controle de acesso.

## Bônus
### Executando os testes
Este projeto fornece uma estrutura de testes robusta para a implementação de controle de acesso em um aplicativo Laravel, utilizando a biblioteca Pest para escrever os testes. Alguns dos principais conceitos abordados na implementação dos testes incluem:
- Testes de Autenticação e Autorização

## Contribuição

Contribuições são bem-vindas! Se você encontrar algum problema ou tiver sugestões para melhorias, sinta-se à vontade para abrir uma *issue* ou enviar um *pull request*.

## Licença

Este projeto é licenciado sob a [MIT License](LICENSE).

---

Certifique-se de adaptar este README às necessidades específicas do seu projeto, incluindo informações adicionais sobre configuração, personalização e uso.