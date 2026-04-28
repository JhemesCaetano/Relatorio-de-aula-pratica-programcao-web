# 🔮 Consulta de Signo Zodiacal

Aplicação web desenvolvida em PHP que permite ao usuário descobrir seu signo zodiacal a partir da data de nascimento.

---

## 📌 Sobre o Projeto

Este projeto foi desenvolvido como parte de uma atividade prática da disciplina de **Programação Web**, com o objetivo de aplicar conceitos de:

* HTML (estrutura)
* CSS + Bootstrap (estilização)
* PHP (processamento no servidor)
* XML (armazenamento de dados)

A aplicação recebe a data de nascimento do usuário, processa a informação no servidor e retorna o signo correspondente com descrição e imagem.

---

## 🚀 Funcionalidades

* ✔ Formulário para inserção da data de nascimento
* ✔ Processamento com PHP (método POST)
* ✔ Leitura de dados via arquivo XML
* ✔ Identificação automática do signo
* ✔ Exibição dinâmica de:

  * Nome do signo
  * Descrição
  * Imagem correspondente
* ✔ Interface estilizada com Bootstrap

---

## 🧠 Lógica da Aplicação

A aplicação realiza os seguintes passos:

1. Recebe a data de nascimento via formulário
2. Converte a data para o formato **dia/mês**
3. Lê os dados do arquivo `signos.xml`
4. Compara a data com os intervalos de cada signo
5. Retorna o signo correspondente

⚠️ Inclui tratamento especial para signos que cruzam o ano (ex: Capricórnio)

---

## 📁 Estrutura do Projeto

```
Project/
 ├── assets/
 │   ├── css/style.css
 │   ├── imgs/
 ├── layouts/
 │   └── header.php
 ├── index.php
 ├── show_zodiac_sign.php
 └── signos.xml
```

---

## 🖥️ Como Executar

### 🔹 Opção 1 — XAMPP (Recomendado)

1. Instale o XAMPP
2. Copie o projeto para:

```
/opt/lampp/htdocs/Project
```

3. Inicie o Apache:

```bash
sudo /opt/lampp/lampp start
```

4. Acesse no navegador:

```
http://localhost/Project
```

---

### 🔹 Opção 2 — Servidor PHP embutido

```bash
cd Project
php -S localhost:8000
```

Acesse:

```
http://localhost:8000
```

---

## 🎨 Recursos Visuais

As imagens dos signos estão localizadas em:

```
assets/imgs/
```

E seguem o padrão de nomes:

```
aries.png
touro.png
gemeos.png
...
```

---

## 🧪 Tecnologias Utilizadas

* PHP
* HTML5
* CSS3
* Bootstrap
* XML

---

## 📚 Aprendizados

Durante o desenvolvimento, foram aplicados conceitos importantes como:

* Manipulação de formulários com POST
* Leitura de arquivos XML com PHP
* Manipulação de datas
* Organização de projeto web
* Separação de responsabilidades (front-end e back-end)

---

## 👨‍💻 Autor

**Jhemes Tony Rosante Caetano**
Engenharia de Software - 4º semestre

---

## 📄 Licença

Este projeto foi desenvolvido para fins acadêmicos.
