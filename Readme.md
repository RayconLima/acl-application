# Sistema de Controle de Acesso (ACL) com Laravel, Vue e Pest

Este é um projeto acadêmico que demonstra como implementar um sistema de Controle de Acesso (ACL) utilizando o framework Laravel em conjunto com Vue.js para a parte frontend e Pest para testes automatizados.

<table>
  <thead>
    <tr>
      <th scope="col">Ferramenta</th>
      <th scope="col">Imagem</th>
      <th scope="col">Documentação</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Laravel 10</th>
      <td>
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9a/Laravel.svg/1969px-Laravel.svg.png" width="75" alt="Laravel" />
      </td>
      <td>
        <a href="https://laravel.com/docs/10.x">https://laravel.com/docs/10.x</a>
      </td>
    </tr>
    <tr>
      <th scope="row">Vue 3</th>
      <td>
        <img src="https://storage.googleapis.com/eti-academy/courses/curso-de-vue-3-_-plataforma-ead.png" width="75" alt="Vue 3" />
      </td>
      <td>
        <a href="https://vuejs.org/guide/introduction">https://vuejs.org/guide/introduction</a>
      </td>
    </tr>
    <tr>
      <th scope="row">Pest</th>
      <td>
        <img src="https://pestphp.com/www/assets/logo.svg" width="75" alt="Pest PHP - testing framework" />
      </td>
      <td>
        <a href="https://pestphp.com/docs/installation">https://pestphp.com/docs/installation</a>
      </td>
    </tr>
    <tr>
      <th scope="row">Docker</th>
      <td>
        <img src="https://cdn4.iconfinder.com/data/icons/logos-and-brands/512/97_Docker_logo_logos-512.png" width="75" alt="Docker" />
      </td>
      <td>
        <a href="https://docs.docker.com/">https://docs.docker.com/</a>
      </td>
    </tr>
  </tbody>
</table>

## Visão Geral

O objetivo deste projeto é fornecer uma estrutura básica para a implementação de um sistema de controle de acesso em uma aplicação Laravel, utilizando Vue.js para a parte frontend e Pest para testes automatizados. A implementação aborda os seguintes aspectos:

- Definição de permissões que representam as ações permitidas em diferentes partes da aplicação.
- Associação direta de permissões aos usuários para controlar o acesso individualmente.
- Verificação de acesso em rotas e recursos com base nas permissões atribuídas aos usuários.
Neste projeto, o foco está na flexibilidade e simplicidade, permitindo que cada usuário tenha permissões específicas sem a necessidade de papéis intermediários. Isso simplifica a gestão de autorização, especialmente em aplicações com uma estrutura de controle de acesso mais direta.
