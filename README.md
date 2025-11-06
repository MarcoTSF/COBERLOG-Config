# 📬 COBERLOG - Configs & PHP Email Sender (PHPMailer + Brevo)

Este repositório contém uma configuração simples e segura para envio de e-mails via **PHPMailer**, com suporte ao provedor **Brevo (ex-Sendinblue)**.

---

## 📁 Conteúdo dos Arquivos

- **.htaccess** --> Protege o diretório de acessos indevidos

- **config.php** --> Contém credenciais e informações do remetente

- **phpmailer/** --> Biblioteca PHPMailer (versão completa)

- **send-email.php** --> Script principal responsável pelo envio dos e-mails

---

## ⚙️ 1. Configuração do arquivo `config.php`

Edite o arquivo `config/config.php` e insira suas credenciais **reais** do servidor SMTP.  
Exemplo:

```php
<?php
return [
  'smtp_host' => 'smtp-relay.brevo.com',
  'smtp_port' => 587,
  'smtp_user' => 'seu_usuario_brevo',
  'smtp_pass' => 'sua_senha_brevo',
  'from_email' => 'contato@seudominio.com.br',
  'from_name'  => 'Formulário do Site'
];
```

⚠️ Atenção: Nunca suba este arquivo público com credenciais reais.
O ideal é manter este repositório sem as informações privadas e adicioná-las apenas no ambiente de produção.

---

## 📨 2. Arquivo send-email.php

Este é o script responsável por:

- Receber os dados enviados via requisição POST (JSON);

- Enviar o e-mail formatado em HTML;

- Retornar uma resposta JSON com o status (success / error).

Exemplo de payload JSON esperado:

```json
{
  "name": "João Silva",
  "email": "joao@email.com",
  "phone": "(31) 99999-9999",
  "message": "Olá, gostaria de saber mais sobre seus serviços."
}
```
Exemplo de integração (Frontend):

```js
fetch('https://seudominio.com.br/send-email.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: nome,
    email: email,
    phone: telefone,
    message: mensagem
  })
})
  .then(res => res.json())
  .then(data => console.log(data))
  .catch(err => console.error(err));
```

---

## 🌐 3. Configuração no Servidor (Host / cPanel)

1 - Envie todos os arquivos para um diretório fora da pasta /public_html se possível (para maior segurança).

- Exemplo:

```
/home/usuario/secure/
├── send-email.php
├── phpmailer/
└── config/
```

2 - No seu site React ou frontend (dentro de /public_html), aponte a requisição Fetch para:

```
https://seudominio.com.br/send-email.php
```

3 - Caso o servidor exija que o script fique dentro do /public_html, use um .htaccess para restringir acesso direto às pastas de configuração:

```php
<FilesMatch "config.php">
  Require all denied
</FilesMatch>
```

---

## 🧩 4. Dependências

Este projeto usa a biblioteca [PHPMailer](https://github.com/PHPMailer/PHPMailer).
Certifique-se de que os arquivos originais da biblioteca estejam dentro da pasta /phpmailer/.

---

## 💡 Boas Práticas

- ✅ Nunca exponha credenciais em repositórios públicos.

- 🔒 Mantenha config.php fora do diretório público do site.

- 🧠 Sempre trate entradas do usuário com htmlspecialchars() (já implementado no script).

- 📧 Configure um e-mail de remetente (from_email) do mesmo domínio do site para evitar bloqueios por SPF/DKIM.

---

## 🏷️ Licença

Este projeto é distribuído sob a licença [MIT](https://opensource.org/licenses/MIT).
Sinta-se à vontade para usar, modificar e adaptar conforme necessário.