# LP2 — Sistema de E-commerce

Projeto acadêmico desenvolvido na disciplina de **Linguagem de Programação 2**, na Fatec Bauru.

Aplicação web simples de comércio eletrônico feita com **PHP procedural, HTML, MySQLi e MySQL/MariaDB**, executada localmente com o **XAMPP**. O projeto mantém a estrutura e a aparência utilizadas nas aulas, sem frameworks.

## Funcionalidades

### Área do comprador (`comp/`)

- Listagem de produtos de todos os vendedores, com nome, preço e categoria.
- Pesquisa por **nome do produto**, por **categoria** ou pelos **dois critérios simultaneamente**.
- Opção de visualizar todos os produtos quando nenhum filtro é informado.
- Exibição de produtos sem categoria como **Sem categoria**.
- Carrinho de compras com adição e remoção de produtos, armazenado em cookie, conforme a implementação original.

### Área do vendedor (`vend/`)

- Login, validação de sessão e logout.
- Cadastro, listagem, edição e exclusão exclusivamente dos produtos do vendedor autenticado.
- Associação automática de cada novo produto à conta autenticada; acesso a produtos de terceiros bloqueado no backend.
- Cadastro, listagem, edição e exclusão de categorias.
- Seleção opcional de categoria ao cadastrar ou editar produtos.
- Exibição da categoria associada aos produtos na listagem administrativa.

A implementação de categorias seguiu a orientação de reaproveitar o CRUD de produtos como referência, acrescentar os controles indispensáveis e utilizar `JOIN` nas consultas que apresentam dados relacionados.

## Organização dos arquivos

```text
sistema/
├── AGENTS.md                  # Regras e orientações para agentes de IA
├── README.md                  # Documentação do projeto
├── banco/
│   ├── 04_migracao_vendedor_obrigatorio.sql # Migração do esquema anterior
│   ├── 05_criacao_completa_sistema.sql     # Instalação nova
│   └── sistema_estrutura.sql             # Estrutura atual (mesmo conteúdo da criação completa)
├── comp/
│   ├── carrinho.php           # Carrinho de compras
│   ├── config.inc.php
│   └── index.php              # Produtos e pesquisa por nome/categoria
├── layout/
│   ├── header.php
│   ├── footer.php
│   └── ...                    # Imagens existentes da interface
├── vend/
│   ├── categoria/
│   │   ├── index.php          # Listagem de categorias
│   │   ├── add.php            # Cadastro
│   │   ├── upd.php            # Edição
│   │   └── del.php            # Exclusão com confirmação
│   ├── prod/
│   │   ├── index.php          # Produtos do vendedor e suas categorias
│   │   ├── add.php            # Cadastro com categoria opcional
│   │   ├── upd.php            # Edição com categoria opcional
│   │   └── del.php            # Exclusão de produtos
│   ├── config.inc.php
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   ├── menu.php               # Links de Produtos e Categorias
│   └── session.php
└── index.php
```

## Banco de dados

A estrutura está documentada em [`banco/sistema_estrutura.sql`](banco/sistema_estrutura.sql). Esse arquivo contém **somente a estrutura** do banco `sistema`, sem dados de usuários, senhas ou produtos.

| Tabela | Campos principais | Finalidade |
| --- | --- | --- |
| `account` | `id`, `username`, `password` | Autenticação do vendedor |
| `categoria` | `categoria_id`, `categoria` | Categorias de produtos |
| `prod` | `id`, `nome`, `preco`, `categoria_id`, `vendedor_id` | Produtos vinculados ao vendedor |

### Relacionamentos

- `prod.vendedor_id` é obrigatório (`NOT NULL`) e referencia `account.id` pela chave estrangeira `fk_prod_vendedor` (1:N).
- O índice `idx_prod_vendedor` auxilia as consultas por vendedor. A chave estrangeira usa `ON UPDATE CASCADE` e `ON DELETE RESTRICT`.
- As categorias são compartilhadas entre vendedores.

- `prod.categoria_id` é uma chave estrangeira para `categoria.categoria_id`.
- A categoria é **opcional**: `prod.categoria_id` aceita `NULL`.
- A exclusão de uma categoria utiliza **`ON DELETE SET NULL`**: os produtos associados não são excluídos; passam a ficar sem categoria.
- As listagens utilizam `LEFT JOIN` quando é necessário mostrar o nome da categoria sem ocultar produtos sem classificação.
- Na pesquisa do comprador, os critérios informados são combinados na cláusula `WHERE` com `AND`.

Não foi introduzida regra de unicidade para os nomes das categorias, pois ela não fazia parte dos requisitos estabelecidos.

**Atenção:** backups completos do banco, credenciais e outros dados locais devem permanecer fora do repositório. Não versionar o arquivo privado de backup `sistema.sql`.

## Execução local

1. Instale ou inicie o XAMPP com Apache e MySQL/MariaDB.
2. Disponibilize o projeto em `htdocs/sistema` ou em um link simbólico equivalente acessível pelo Apache.
3. Para instalação nova, execute apenas um dos scripts `banco/05_criacao_completa_sistema.sql` ou `banco/sistema_estrutura.sql` em uma instância MariaDB sem o banco `sistema`. Ambos criam o mesmo banco e suas tabelas, sem dados.
   - Para um banco anterior que já possui categorias e ainda não possui `vendedor_id`, faça backup e execute uma única vez `banco/04_migracao_vendedor_obrigatorio.sql`. **A migração exclui permanentemente todos os produtos existentes**, mas preserva as contas e categorias. Não execute em banco já migrado.
   - Cadastre localmente as contas necessárias ao login, usando a função `PASSWORD()` do MariaDB, conforme a autenticação acadêmica vigente. Não publique credenciais.
4. Confira os parâmetros de conexão MySQLi nos arquivos PHP conforme seu ambiente. A aplicação acadêmica usa o nome de banco `sistema` diretamente nas conexões.
5. Abra **http://localhost/sistema/**.

Os links da aplicação e as imagens pressupõem o caminho `/sistema/`.

### Testes sem alterar o banco principal

Para testes que cadastram, editam ou excluem dados, utilize uma **cópia isolada** do banco (por exemplo, `sistema_teste`) e uma cópia da aplicação configurada para apontar para esse banco. A simples criação de `sistema_teste` não redireciona o código, pois as conexões contêm o nome do banco.

Antes de executar testes destrutivos, confirme a base de dados efetivamente utilizada. Não substitua o banco original sem backup e autorização.

## Implementação das categorias

As modificações foram realizadas de forma incremental:

1. **Preparação do esquema:** tabela `categoria`, coluna opcional `prod.categoria_id` e chave estrangeira com `ON DELETE SET NULL`.
2. **CRUD de categorias:** criação de `vend/categoria/` e inclusão do link no menu do vendedor.
3. **Vínculo dos produtos:** seleção da categoria no cadastro e na edição; exibição na listagem com `LEFT JOIN`.
4. **Pesquisa do comprador:** busca por nome, categoria ou ambos e exibição da categoria dos produtos.
5. **Correção visual:** ajuste da ordem de exibição das células de preço e categoria na tabela administrativa.

A implementação das categorias preservou o estilo procedural e os fluxos então existentes de autenticação e carrinho.

## Implementação multivendedor

A autenticação utiliza consultas preparadas e registra o ID efetivamente autenticado em `$_SESSION["CONTA_ID"]`, regenerando o identificador da sessão. O cadastro obtém o vendedor a partir da sessão, não do formulário. A listagem filtra por `vendedor_id`; a leitura para edição/exclusão e as operações de alteração e exclusão exigem simultaneamente o ID do produto e o ID do vendedor. O catálogo do comprador permanece geral.

## Validação e limites

Durante o desenvolvimento, foram relatadas as seguintes verificações:

- `php -l` executado nos nove arquivos PHP criados ou modificados, sem erro de sintaxe.
- `git diff --check` sem problemas de whitespace nos arquivos rastreados.
- Testes manuais no navegador e correção de um problema observado na ordenação visual das colunas da listagem administrativa.

Na entrega multivendedor, o responsável relatou funcionamento local após a atualização do banco; o commit foi publicado após `git diff --cached --check` sem saída. Não há registro de uma suíte automatizada de integração.

Para validar o isolamento, em banco de testes, utilize duas contas distintas: cadastre produtos em ambas, confira as listagens, tente editar e excluir produtos alheios alterando o ID na URL e verifique o catálogo geral do comprador. Confirme também as restrições da chave estrangeira.

A autenticação com `PASSWORD()` e o carrinho original são legados acadêmicos, não uma garantia de segurança para produção. A compatibilidade da autenticação requer MariaDB com essa função disponível.

Essas verificações não substituem uma suíte automatizada de integração. Para novas mudanças, repetir os testes de cadastro/edição/exclusão de categorias, produtos com e sem categoria, busca combinada, login e carrinho em ambiente isolado.

## Versionamento e preservação

A versão inicial do projeto é identificada pelo commit `03e3a8242bf018e514dea207e6f2a53cec188b00`.

As funcionalidades de categorias foram desenvolvidas na branch `feat/categorias` e estão presentes na `main`. A implementação multivendedor foi publicada na `main` no commit `70766e0` (26/11/2026), preservando o histórico anterior. Não há número de versão semântica definido para essa entrega. A exclusão de branches depende de autorização do responsável.

As regras para trabalhos posteriores e para agentes de IA estão em [`AGENTS.md`](AGENTS.md).

