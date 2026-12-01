<?php include_once './includes/header.php'; ?>

    <main class="conteudo-principal container-form">
        <section class="card-form">
            <div class="cabecalho-form">
                <h2>Criar Donta de Doador</h2>
                <p>Preencha seus dados para participar das campanhas de arrecadação</p>
            </div>
            <?php if(isset($_GET['erro'])){
                $mensagensErro = [
                    'campos_obrigatorios' => 'Por favor, preencha todos os campos',
                    'email-invalido' => 'O email informado é inválido',
                    'senha_curta' => 'A senha deve ter no mínimo 6 caracteres',
                    'endereco_invalido' => 'O endereço informado é inválido',
                    'email_existente' => 'O email informado já está cadastrado',
                    'sistema' => 'Ocorreu um erro no sistema. Tente novamente mais tarde.'
                ];
                $codigo = $_GET['erro'];
                $texto = $mensagensErro[$codigo] ?? 'Erro desconhecido';
                echo "<div class='alerta alerta-erro'>".htmlspecialchars($texto)."</div>";
            } ?>
            <form id="form-cadastro" name="form-cadastro" class="formulario" method="POST" action="./actions/auth_cadastro.php">
                <fieldset class="grupo-secao">
                    <legend>Dados Pessoais e Acesso</legend>
                    <div class="grupo-input">

                        <label for="nome">Nome Completo</label>
                        <input 
                            type="text" 
                            name="nome" id="nome" 
                            placeholder="Nome Completo Aqui" 
                            maxlength="150" 
                            required
                        >
                    </div>

                    <div class="grupo-input">
                        <label for="email">E-mail</label>
                        <input 
                            type="email" name="email" 
                            id="email" 
                            placeholder="Exemplo@email.com" 
                            maxlength="150" 
                            required
                        >
                    </div>

                    <div class="linha-dupla">

                        <div class="grupo-input">
                            <label for="senha">Senha</label>
                            <input 
                                type="password" 
                                name="senha" 
                                id="senha" 
                                placeholder="Mínimo 6 caracteres" 
                                minlength="6" 
                                required
                            >
                        </div>

                        <div class="grupo-input">
                            <label for="confirma-senha">Confirme Senha</label>
                            <input 
                                type="password" 
                                name="confirma-senha" 
                                id="confirma-senha" 
                                placeholder="Mínimo 6 caracteres" 
                                minlength="6" 
                                required
                            >
                            <small id="erro-senha" class="mensagem-erro"></small>
                        </div>

                    </div>
                </fieldset>
                <fieldset class="grupo-secao">

                    <legend>Endereço para logística de coleta</legend>

                    <div class="linha-dupla">
                        <div class="grupo-input">
                            <label for="cep">CEP</label>
                            <input 
                                type="text" 
                                name="cep" 
                                id="cep" 
                                placeholder="12345-678" 
                                maxlength="9" 
                                required
                            >
                            <small id="cep-status" class="texto-ajuda">Digite o cep para preenchimento automático</small>
                        </div>
                        
                        <div class="grupo-input">
                            <label for="bairo">Bairro</label>
                            <input 
                                type="text"
                                id="bairro"
                                name="bairro"
                                placeholder="preenchimento automático"
                                required
                            >
                        </div>   
                    </div>
                    <div class="grupo-input">
                        <label for="logradouro">Logradouro</label>
                        <input
                            type="text"
                            id="logradouro"
                            name="logradouro"
                            placeholder="Ex: Rua Exemplo, 123"
                            maxlength="200"
                            required
                        >
                    </div>

                    <div class="linha-dupla">
                        <div class="grupo-input">
                            <label for="cidade">Cidade</label>
                            <input 
                                type="text"
                                id="cidade"
                                name="cidade"
                                placeholder="preenchimento automático"
                                maxlength="100"
                                required
                            >

                        </div>
                        <div class="grupo-input">
                            <label for="uf">Estado</label>
                            <input 
                                type="text"
                                id="uf"
                                name="uf"
                                placeholder="preenchimento automático"
                                maxlength="2"
                                required
                            >

                        </div>
                    </div>

                </fieldset>
                <button type="submit" class="btn-sustentavel btn-bloco btn-grande">Cadastrar</button>
            </form>
            <div class="rodape-form">
                <p>Já tem uma conta? <a href="login.php">Faça login</a></p>
            </div>
        </section>
    </main>

<?php include_once './includes/footer.php'; ?>