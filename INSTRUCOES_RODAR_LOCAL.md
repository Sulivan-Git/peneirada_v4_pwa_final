# 🚀 Como Rodar o Peneirada Localmente (Docker)

Siga estes passos para ter o site funcionando no seu notebook para a apresentação do dia 20.

## 1. Pré-requisitos
*   Ter o **Docker Desktop** instalado e aberto.

## 2. Como subir o site
1.  Abra o terminal (PowerShell ou CMD) na pasta do projeto.
2.  Execute o comando:
    ```bash
    docker-compose up -d --build
    ```
3.  Aguarde alguns instantes até que os containers estejam "Running".

## 3. Acessar o Projeto
Abra o navegador e use os links abaixo:
*   **Site (Página Inicial):** [http://localhost:1521](http://localhost:1521)
*   **Gerenciador de Banco (phpMyAdmin):** [http://localhost:1522](http://localhost:1522)
    *   *Usuário:* `root`
    *   *Senha:* `root123`

## 4. Importar o Banco de Dados (Caso o site apareça vazio)
O Docker já tenta importar automaticamente, mas se não funcionar:
1.  Acesse o **phpMyAdmin** ([http://localhost:1522](http://localhost:1522)).
2.  Clique no banco **peneirada** à esquerda.
3.  Vá na aba **Importar**.
4.  Selecione o arquivo `infra/sql/001_init.sql`.
5.  Clique em **Executar** no final da página.

## 📱 Como mostrar no Celular
1.  Descubra o IP do seu notebook (digite `ipconfig` no terminal e procure por `IPv4 Address`).
2.  No celular (conectado ao mesmo Wi-Fi), digite: `http://SEU_IP:1521`.
3.  O site abrirá com o visual mobile que eu criei!

---
**Dica para a apresentação:** Deixe o Docker rodando antes de começar e teste o acesso pelo celular 10 minutos antes. Boa sorte! ⚽️🏆
