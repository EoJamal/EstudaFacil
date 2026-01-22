CREATE DATABASE EstudaFacil;
USE EstudaFacil;

CREATE TABLE Usuario(
	Id_Usuario INT PRIMARY KEY AUTO_INCREMENT,
	Nome VARCHAR(30),
    Apelido VARCHAR(10),
	Email VARCHAR(50),
	Telefone CHAR(15),
    Senha VARCHAR(255),
	Bio VARCHAR (150),
    perfil ENUM ('USER', 'ADM') NOT NULL,
    foto VARCHAR(100) DEFAULT 'padrao.png'
);

CREATE TABLE Disciplina(
	Id_Disciplina INT PRIMARY KEY AUTO_INCREMENT,
	Nome VARCHAR(30)
);

CREATE TABLE Pergunta(
	Id_Pergunta INT PRIMARY KEY AUTO_INCREMENT,
    Assunto VARCHAR(150),
    Id_Disciplina INT,
    Id_Usuario INT,
    FOREIGN KEY (Id_Disciplina) REFERENCES Disciplina (Id_Disciplina),
    FOREIGN KEY (Id_Usuario) REFERENCES Usuario (Id_Usuario)
    );
    
CREATE TABLE Resposta(
	Id_Resposta INT PRIMARY KEY AUTO_INCREMENT,
    Resposta VARCHAR(150),
    Id_Pergunta INT,
    Id_Usuario INT,
    FOREIGN KEY (Id_Pergunta) REFERENCES Pergunta (Id_Pergunta),
    FOREIGN KEY (Id_Usuario) REFERENCES Usuario (Id_Usuario)
    );
    
CREATE TABLE Material_Didatico(
	Id_Material INT PRIMARY KEY AUTO_INCREMENT,
	Assunto VARCHAR (150),
    PalavraChave1 VARCHAR (15),
    PalavraChave2 VARCHAR (15),
    PalavraChave3 VARCHAR (15),
    link MEDIUMTEXT ,
    arquivo MEDIUMTEXT,
    Id_Usuario INT,
    FOREIGN KEY (Id_Usuario) REFERENCES Usuario (Id_Usuario),
    Id_Disciplina INT,
    FOREIGN KEY (Id_Disciplina) REFERENCES Disciplina (Id_Disciplina)
);
    
    INSERT INTO Usuario VALUES
    (null, "Jamal", null, "jamal@gmail.com", null,a '$2y$10$JIzfKr7bv5a2wZL9j/7u6Oda69rD/ruAsZXfSWZ0QJIK8WjR1Lz/i', null, 'USER', null),
    (null, "Felipe", null, "felipe@gmail.com", null, '$2y$10$XUTkA.MGOiiIM1boB69yDONE2IBUT5dKwOV0wXd0lubwrmbPgJDmy', null, 'USER', null),
    (null, "Administrador", null, "adm@gmail.com", null, '$2y$10$WdtWAj1xNMLgsRryNipuUeZt2st1fRfNdS72Kx4lS2uFz1zhcGo4K', null, 'ADM', null);
    
    insert into Disciplina values
    (null, "Matemática"),
    (null, "Português"),
    (null, "Inglês");
    
    INSERT INTO Pergunta value
    (null, 'Qual a fórmula de bhaskara?', 1, 1),
    (null, 'O que é um sujeito?', 2, 1);
    
    INSERT INTO Resposta value
    (null, "É de matemática", 1, 1),
    (null, "A fórmula é x = (-b ± √(b² - 4ac)) / 2a.", 1, 2),
    (null, "não sei", 2, 2);