CREATE DATABASE db_web_loja;

use db_web_loja;

create table produtos(
id int not null AUTO_INCREMENT PRIMARY KEY,
descricao char(100) not null,
quantidade int not null,
categoria char(50) not null,
preco decimal(10,2) not null,
data_cadastro date default CURRENT_TIMESTAMP
);