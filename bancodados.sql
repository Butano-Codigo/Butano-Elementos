CREATE DATABASE quimica;
USE quimica;
CREATE TABLE elementos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    simbolo VARCHAR(5) NOT NULL UNIQUE,
    numero_atomico INT NOT NULL UNIQUE,
    grupo_quimico VARCHAR(100) NOT NULL
);
INSERT INTO elementos (nome, simbolo, numero_atomico, grupo_quimico) VALUES
('Hidrogênio', 'H', 1, 'Não metal'),
('Hélio', 'He', 2, 'Gás nobre'),
('Lítio', 'Li', 3, 'Metal alcalino'),
('Berílio', 'Be', 4, 'Metal alcalino-terroso'),
('Boro', 'B', 5, 'Semimetal'),
('Carbono', 'C', 6, 'Família do carbono'),
('Nitrogênio', 'N', 7, 'Família do nitrogênio'),
('Oxigênio', 'O', 8, 'Calcogênio'),
('Flúor', 'F', 9, 'Halogênio'),
('Neônio', 'Ne', 10, 'Gás nobre'),
('Sódio', 'Na', 11, 'Metal alcalino'),
('Magnésio', 'Mg', 12, 'Metal alcalino-terroso'),
('Alumínio', 'Al', 13, 'Família do boro'),
('Silício', 'Si', 14, 'Família do carbono'),
('Fósforo', 'P', 15, 'Família do nitrogênio'),
('Enxofre', 'S', 16, 'Calcogênio'),
('Cloro', 'Cl', 17, 'Halogênio'),
('Potássio', 'K', 19, 'Metal alcalino'),
('Cálcio', 'Ca', 20, 'Metal alcalino-terroso'),
('Ferro', 'Fe', 26, 'Metal de transição');
