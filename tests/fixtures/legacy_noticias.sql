-- Dump FALSO da tabela `noticias` do site antigo, só para testes.
-- Estrutura inferida do código antigo (não havia migration). Textos fictícios.
CREATE TABLE noticias (
    id INTEGER PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    noticia TEXT,
    foto VARCHAR(255) NULL,
    autor VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

INSERT INTO noticias (id, titulo, noticia, foto, autor, created_at, updated_at) VALUES
(1, 'INSS muda regra de prova de vida', '<p>O INSS passou a fazer a prova de vida de forma automática, cruzando dados de outros órgãos.</p>', 'prova-vida.png', 'Admin Teste', '2024-04-17 19:30:00', '2024-04-18 12:00:00'),
(2, 'Plano de saúde deve custear tratamento', '<p>Decisão determinou que o plano de saúde cubra o tratamento indicado pelo médico.</p>', NULL, 'Pessoa Que Saiu', '2024-05-02 13:00:00', '2024-05-02 13:00:00'),
(3, 'Professores da rede estadual e o cálculo da sexta-parte', '```<p>Professores podem ter diferenças no cálculo da sexta-parte.</p><script>alert("x")</script><p onclick="roubar()">Veja os documentos.</p>', 'WhatsApp Image 2024-04-17.jpeg', 'admin teste', '2024-06-10 02:15:00', '2024-06-10 02:15:00');
