# ponderadaProg

Este repositório contém o código desenvolvido para a atividade ponderada de programação, utilizando uma arquitetura baseada em serviços da AWS (Amazon Web Services).

## Descrição do Projeto

O projeto consiste em um sistema web simples, desenvolvido em PHP, que realiza operações de cadastro e consulta de funcionários em um banco de dados hospedado na AWS RDS. O frontend foi configurado em uma instância EC2, seguindo as melhores práticas de segurança e configuração recomendadas pela AWS.

## Infraestrutura Utilizada

- **Amazon RDS**: Criação de uma instância de banco de dados (MariaDB/MySQL ou PostgreSQL) para armazenar os dados da aplicação.
- **Amazon EC2**: Criação de uma instância para hospedar o servidor web Apache e o frontend em PHP.

## Passos Realizados

1. **Criação da instância RDS** para o banco de dados.
2. **Criação da instância EC2** para o servidor web.
3. **Conexão à instância EC2 via SSH**:
	```bash
	ssh -i /caminho/para/sua-chave.pem ec2-user@ec2-endereco-publico-dns
	```
4. **Atualização do sistema**:
	```bash
	sudo dnf update -y
	```
5. **Instalação do Apache, PHP e driver do banco**:
	- Para MariaDB/MySQL:
	  ```bash
	  sudo dnf install -y httpd php php-mysqli mariadb105
	  ```
	- Para PostgreSQL:
	  ```bash
	  sudo dnf install -y httpd php php-pgsql postgresql15
	  ```
6. **Inicialização do Apache**:
	```bash
	sudo systemctl start httpd
	sudo systemctl enable httpd
	```
7. **Configuração de permissões para o diretório web**:
	```bash
	sudo usermod -a -G apache ec2-user
	exit
	# Faça login novamente
	sudo chown -R ec2-user:apache /var/www
	sudo chmod 2775 /var/www
	find /var/www -type d -exec sudo chmod 2775 {} \;
	find /var/www -type f -exec sudo chmod 0664 {} \;
	```
8. **Criação do arquivo de configuração do banco** (`dbinfo.inc`) fora da raiz do documento para segurança:
	```php
	<?php
	define('DB_SERVER', 'endpoint_da_rds');
	define('DB_USERNAME', 'usuario');
	define('DB_PASSWORD', 'senha');
	define('DB_DATABASE', 'nome_do_banco');
	?>
	```
9. **Criação do frontend em PHP** (`SamplePage.php`) para cadastro e consulta de funcionários.
10. **Testes de conexão e funcionamento** acessando `http://ec2-endereco-publico-dns/SamplePage.php`.
11. **Recomendações de segurança**: Configurar HTTPS e restringir acesso à instância RDS apenas à VPC.
12. **Finalização**: Após os testes, excluir as instâncias EC2 e RDS conforme documentação da AWS.

## Observações

- O código PHP conecta-se ao banco de dados, cria a tabela de funcionários se necessário, permite cadastro via formulário e exibe os dados cadastrados.
- As credenciais do banco devem ser mantidas fora da raiz do documento web para maior segurança.
- Para mais detalhes sobre cada etapa, consulte a documentação oficial da AWS.
- Link vídeo: https://drive.google.com/file/d/1nCtb4ZguYN9INQtbn6du6A_9Pm_OWTsS/view?usp=sharing 
---

**Autor:** Yanomafpk
