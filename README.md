 
Instituto Federal do Maranhão - IFMA Campus Grajaú
ADS 
Prof. Paulo Ericson
Programação Web I
Data: 06/07/2026














RELATÓRIO TÉCNICO

KINACHI 
 Site de Receitas Culinárias

Integrantes: Christiano Caragiu, Evandro Lucas e José Fabricio











Grajaú - MA
2026

1. Descrição do Problema

Hoje em dia, muitas pessoas procuram receitas na internet, mas nem sempre encontram um site fácil de usar. Em alguns casos, as páginas possuem muitos anúncios, são difíceis de navegar ou não permitem que o usuário organize suas próprias receitas.
Pensando nisso, criamos o Kinachi, um site onde os usuários podem cadastrar, visualizar, editar, excluir e favoritar receitas de forma simples e organizada.

2. Justificativa da Solução Proposta
O Kinachi foi criado para facilitar o acesso e a organização de receitas culinárias. Com ele, qualquer usuário pode criar uma conta e guardar suas receitas em um só lugar. Além disso, o site possui uma interface simples, tornando o uso mais fácil para qualquer pessoa.
O projeto também ajudou a colocar em prática os conhecimentos aprendidos durante a disciplina, como programação, banco de dados e desenvolvimento de sites.

3. Requisitos
Requisitos Funcionais:
•	Permitir o cadastro de usuários.
•	Permitir que o usuário faça login.
•	Permitir cadastrar receitas.
•	Mostrar as receitas cadastradas.
•	Permitir editar as próprias receitas.
•	Permitir excluir receitas.
•	Permitir que o usuário adicione ou remova receitas de uma lista de "Favoritos".
•	Salvar todas as informações no banco de dados.
Requisitos Não Funcionais:
•	Interface simples e fácil de usar.
•	Funcionar em computadores e celulares (responsivo).
•	Utilizar PHP e MySQL.
•	Funcionar nos principais navegadores.
•	Manter o código organizado para facilitar futuras alterações.

4. Tecnologias Utilizadas
As seguintes tecnologias foram utilizadas no desenvolvimento do projeto:
•	HTML: Utilizado para criar a estrutura e o esqueleto de todas as páginas do site.
•	CSS: Responsável por definir a identidade visual, cores e estilização geral do sistema.
•	Bootstrap: Framework (conjunto de ferramentas prontas) de CSS utilizado para deixar a interface organizada, moderna e totalmente responsiva (adaptável a celulares e computadores).
•	PHP: Linguagem de programação executada no servidor, usada para desenvolver a lógica do sistema (como o controle de login e o gerenciamento das receitas).
•	MySQL: Sistema de gerenciamento de banco de dados utilizado para armazenar as informações dos usuários, das receitas e dos favoritos de forma segura.
•	Apache: Servidor web que recebe as requisições dos usuários pelo navegador e entrega as páginas PHP processadas.
•	XAMPP: Pacote de software gratuito que funciona como um ambiente de desenvolvimento local. Ele une o servidor Apache, o banco de dados MySQL e o interpretador PHP em um só lugar, permitindo testar o site no computador antes de colocá-lo na internet.
•	Visual Studio Code: Editor de código utilizado para escrever e organizar os arquivos do projeto.
•	Git e GitHub: Ferramentas usadas para o controle de versão e para salvar o histórico de alterações feitas no código.

5. Mapeamento da Funcionalidade: Favoritos
Para detalhar o funcionamento do novo recurso de favoritos, a tabela abaixo mostra as ações do usuário, o que o sistema processa e o que muda no banco de dados:
Ação do Usuário	Comportamento do Sistema	Impacto no Banco de Dados (MySQL)
Clicar no ícone de "Estrela" ou "Coração" na receita	O site identifica o usuário logado e a receita selecionada. A interface muda visualmente para indicar que foi favoritada.	Insere um novo registro na tabela de favoritos relacionando o id_usuario ao id_receita.
Acessar o menu "Meus Favoritos"	O sistema busca apenas as receitas marcadas como favoritas daquele usuário específico e as exibe na tela.	Executa uma consulta baseada no id_usuario conectado para puxar as receitas salvas na tabela de favoritos.
Desmarcar o ícone de favoritos	O site atualiza o botão na tela e remove aquela receita da lista de exibição do usuário.	Remove o registro correspondente da tabela de favoritos no banco de dados.

6. Manual Básico de Utilização
Cadastro
1.	Acesse a página de cadastro.
2.	Preencha os dados solicitados.
3.	Clique no botão Cadastrar.

Login
1.	Acesse a página de login.
2.	Digite seu e-mail e sua senha.
3.	Clique em Entrar.

Página Inicial
Depois do login, o usuário poderá visualizar todas as receitas disponíveis no site.
Cadastrar uma Receita
1.	Clique em Nova Receita.
2.	Digite o nome da receita.
3.	Informe os ingredientes.
4.	Escreva o modo de preparo.
5.	Clique em Salvar.

Visualizar uma Receita
Na página inicial, basta selecionar uma receita para ver todas as suas informações e o modo de preparo completo.

Gerenciar Favoritos
•	Adicionar: Ao visualizar qualquer receita, clique no botão Favoritar para salvá-la em sua lista pessoal.
•	Visualizar salvos: No menu superior, clique em Meus Favoritos para ver todas as receitas que você guardou.
•	
Editar uma Receita
Caso queira fazer alguma alteração em uma receita criada por você, clique no botão Editar, modifique os dados necessários e clique em salvar novamente.

Excluir uma Receita
Se desejar remover definitivamente uma receita que você criou, basta clicar no botão Excluir. A receita será apagada do sistema de forma permanente.

