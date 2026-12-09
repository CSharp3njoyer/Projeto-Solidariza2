-- drop database solidariza;
create database solidariza;
use solidariza;


-- tabela usuários
create table usuarios (
    id int auto_increment primary key,
    nome varchar(120) not null,
    email varchar(150) not null unique,
    senha varchar(255) not null,
    cep char(8) not null,
    logradouro varchar(150) not null,
    bairro varchar(100) not null,
    cidade varchar(100) not null,
    uf varchar(2) not null,
    nivel_acesso enum('doador', 'admin') default 'doador',
    data_cadastro datetime not null default current_timestamp
);


-- tabela campanhas
create table campanhas (
    id int auto_increment primary key,
    titulo varchar(150) not null,
    descricao text not null,
    status enum('ativa', 'encerrada') not null default 'ativa',
    data_criacao datetime not null default current_timestamp
);

-- tabela doações
create table doacoes (
    id int auto_increment primary key,
    usuario_id int not null,
    campanha_id int not null,
    item_descricao varchar(255) not null,
    quantidade int not null,
    status_logistica enum('pendente', 'aprovado', 'coletado') not null default 'pendente',
    data_registro datetime not null default current_timestamp,
    foreign key (usuario_id) references usuarios(id),
    foreign key (campanha_id) references campanhas(id)
);


insert into campanhas (titulo, descricao, status) values
('Campanha do agasalho', 'Arrecadação de roupas de inverno, corbertores e calçados em bom estado para famílias em situação de vulnerabilidade.', 'ativa'),
('Cesta básica solidaria', 'Does alimentos não perecíveis e itens de higiene para montagem de cestas destinadas a comunidade local.', 'ativa'),
('Móveis que transformam', 'Doe móveis usados e eletrodomésticos em bom estado.', 'ativa');

select * from campanhas;
SELECT * from usuarios;

INSERT INTO usuarios (nome, email, senha, cep, logradouro, bairo, cidade, uf, nivel_acesso, data_cadastro) VALUES
('CARLOS ADMIN', 'admin@adm.com', '$2y$10$2RDT28k5pEPkxuculsWTKuYsf54sbBb3hj3ySfKcIVZCpqQ0HPY2G', '63240970', 'Rua José Leite Martins', 'Centro', 'Abaiara', 'CE', 'admin', '2026-12-08 11:17:46');
-- UPDATE usuarios SET nivel_acesso = 'admin' where id = 3;