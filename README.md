# Seu Signo 🌙

Uma aplicação web interativa que descobre o signo zodiacal do usuário a partir de sua data de nascimento.

## 📋 Descrição

**Seu Signo** é uma aplicação PHP que permite aos usuários inserir sua data de nascimento e descobrir qual é seu signo zodiacal. A aplicação possui uma interface moderna e responsiva, construída com HTML5, CSS3 e Bootstrap.

## ✨ Características

- 🌟 **Interface Moderna**: Design elegante com tema astronômico
- 📱 **Responsivo**: Funciona perfeitamente em dispositivos móveis e desktop
- 🔒 **Validação de Dados**: Validação segura das datas inseridas
- 📊 **Dados em XML**: Armazenamento dos dados dos signos em arquivo XML
- ⚡ **Rápido e Leve**: Aplicação simples e eficiente

## 🚀 Como Usar

### Pré-requisitos

- PHP 7.0 ou superior
- Servidor web (Apache, Nginx, etc.)
- XAMPP (recomendado para desenvolvimento local)

### Instalação

1. Coloque os arquivos do projeto no diretório raiz do seu servidor web:
   ```
   c:\xampp\htdocs\projct\
   ```

2. Inicie o servidor Apache via XAMPP

3. Acesse a aplicação no navegador:
   ```
   http://localhost/projct/
   ```

### Uso da Aplicação

1. Abra a página inicial (`index.php`)
2. Insira sua data de nascimento no campo de data
3. Clique no botão "Descobrir Meu Signo"
4. Veja o resultado com informações sobre seu signo zodiacal

## 📁 Estrutura do Projeto

```
projct/
├── index.php                    # Página inicial com formulário
├── show_zodiac_sign.php         # Página de resultado do signo
├── layoutsheader.php            # Cabeçalho e estrutura comum
├── signos.xml                   # Dados dos signos zodiacais
├── style.css                    # Estilos CSS
├── layouts/                     # Arquivos de layout adicionais
└── README.md                    # Este arquivo
```

## 🔧 Detalhes Técnicos

### Fluxo da Aplicação

1. **Página Inicial** (`index.php`)
   - Exibe um formulário para inserção da data de nascimento
   - Utiliza input HTML5 `date` para seleção confortável da data
   - Máximo de data é o dia atual

2. **Processamento** (`show_zodiac_sign.php`)
   - Recebe a data via POST
   - Valida o formato e a validade da data
   - Carrega os dados dos signos do arquivo XML
   - Compara a data inserida com os períodos dos signos
   - Retorna o signo zodiacal correspondente

3. **Dados dos Signos** (`signos.xml`)
   - Arquivo XML contendo os 12 signos zodiacais
   - Cada signo possui data de início e fim
   - Caso especial para Capricórnio (cruza a virada do ano)

### Validação de Datas

A aplicação utiliza a classe PHP `DateTime` para:
- Converter strings de data para objetos DateTime
- Validar datas inválidas (ex: 30 de fevereiro)
- Comparar períodos de forma segura
- Tratamento especial para datas que cruzam o ano novo

## 🎨 Tecnologias Utilizadas

- **Backend**: PHP 7.0+
- **Frontend**: HTML5, CSS3
- **Framework CSS**: Bootstrap
- **Ícones**: Bootstrap Icons
- **Dados**: XML
- **Servidor**: Apache (XAMPP)

## 📝 Funcionalidades Principais

### Entrada de Dados
- Input de data nativa do HTML5
- Validação de data máxima (não permite datas futuras)
- Máscara visual do seletor de data

### Processamento
- Conversão segura de formato de data
- Comparação aritmética de datas (formato MMDD)
- Tratamento de casos especiais (datas que cruzam o ano)

### Saída
- Exibição clara do signo zodiacal
- Informações adicionais sobre o signo
- Design visual atraente

## 🔐 Segurança

- ✅ Validação rigorosa de entrada de dados
- ✅ Uso de `DateTime::createFromFormat()` para parsing seguro
- ✅ Verificação de métodos HTTP (POST)
- ✅ Sanitização de dados de entrada
- ✅ Redirecionamento em caso de requisições inválidas

## 🛠️ Desenvolvimento

### Estrutura do Código

Cada arquivo PHP contém comentários descritivos:
- Explicação do propósito do arquivo
- Descrição das responsabilidades
- Ponto de atenção para lógica complexa

### Exemplo de Extensão

Para adicionar novas funcionalidades:

1. **Adicionar novos signos**: Edite `signos.xml`
2. **Modificar o design**: Atualize `style.css`
3. **Alterar a lógica**: Modifique o PHP conforme necessário

## 📚 Referências

- [Documentação PHP DateTime](https://www.php.net/manual/pt_BR/class.datetime.php)
- [Bootstrap Documentation](https://getbootstrap.com/docs/)
- [HTML5 Date Input](https://developer.mozilla.org/en-US/docs/Web/HTML/Element/input/date)

## 📄 Licença

Este projeto é fornecido como está, sem restrições especificadas.

## 👤 Autor

Desenvolvido como parte de um projeto educacional.

## 📞 Suporte

Para dúvidas ou problemas:
- Verifique se o servidor Apache está rodando
- Confirme que os arquivos estão no diretório correto
- Verifique os logs do servidor para mensagens de erro

---

**Divirta-se descobrindo seu signo! 🌙✨**
