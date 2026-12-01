# Mesa & Tradição

Aplicação web desenvolvida em Laravel para apresentar os pratos e as categorias do restaurante **Mesa & Tradição**, permitindo consultar pratos por categoria, filtrar opções vegetarianas e aceder ao detalhe de cada prato.

## Autoria

* Nicole Santos Sousa - a22507485

## Como pôr o projeto a correr a partir de um clone

1. Clonar o repositório e aceder à pasta do projeto: `git clone <url-do-repositorio>` e `cd restaurante`.
2. Instalar as dependências PHP com `composer install`.
3. Criar o ficheiro de ambiente com `cp .env.example .env`, abrir o `.env` e configurar as variáveis da base de dados (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
4. Gerar a chave da aplicação com `php artisan key:generate`.
5. Criar a base de dados no servidor local (por exemplo, `restaurante`) e executar `php artisan migrate:fresh --seed`.
6. Arrancar o servidor local com `php artisan serve` e abrir `http://127.0.0.1:8000` no navegador.

## Declaração de uso de IA

Este projeto foi desenvolvido com o apoio de inteligência artificial como ferramenta auxiliar para esclarecer dúvidas sobre a estrutura do Laravel, rever os requisitos do enunciado, melhorar estilos CSS e apoiar a redação deste `README.md` (como colocar o projeto a correr a partir de um clone). 
Todo o código e configuração foram revistos, adaptados e testados manualmente com o apoio da Ficha de Guia disponibilizada no Moodle.