<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login/NEXT-CLASS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #000000ff 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
        }
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }
        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }
        .auth-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            overflow: hidden;
            animation: fadeIn 0.5s ease;
        }
        .auth-header {
            background: linear-gradient(135deg, #000000ff 0%, #2575fc 100%);
            color: white;
            padding: 25px;
            text-align: center;
        }
        .auth-header h2 {
            margin: 0;
            font-weight: 700;
        }
        .auth-form {
            padding: 25px;
        }
        .form-control {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            transition: border-color 0.3s;
        }
        .form-control:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 0.25rem rgba(106, 17, 203, 0.25);
        }
        .btn-auth {
            background: linear-gradient(135deg, #2575fc 100%);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            font-weight: 600;
            margin-top: 10px;
            transition: all 0.3s;
        }
        .btn-auth:hover {
            background: linear-gradient(135deg, #000000ff 0%, #1c67e3 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .auth-footer {
            text-align: center;
            padding: 15px;
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }
        .auth-switch {
            color: #6a11cb;
            cursor: pointer;
            font-weight: 600;
            transition: color 0.3s;
        }
        .auth-switch:hover {
            color: #2575fc;
            text-decoration: underline;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 12px;
            color: #6c757d;
            z-index: 5;
        }
        .input-group {
            position: relative;
        }
        .fade-out {
            animation: fadeOut 2s forwards;
            animation-delay: 3s;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; display: none; }
        }
        @media (max-width: 480px) {
            .auth-container {
                margin: 10px;
            }
            .auth-header, .auth-form {
                padding: 20px;
            }
            .back-button {
                top: 10px;
                left: 10px;
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <!-- Botão para voltar ao index.html -->
    <button class="back-button" onclick="goToIndex()">
        <i class="fas fa-arrow-left"></i>
    </button>
    
    <div class="auth-container">
        <div class="auth-header">
            <h2><i class="fas fa-lock"></i> Área de Login</h2>
            <p class="mb-0">Acesse sua conta ou cadastre-se</p>
        </div>
        
        <div class="auth-form">
            <!-- Alertas -->
            <div id="errorAlert" class="alert alert-danger" role="alert">
                <!-- Mensagem de erro será inserida aqui via JavaScript -->
            </div>
            
            <div id="successAlert" class="alert alert-success" role="alert">
                <!-- Mensagem de sucesso será inserida aqui via JavaScript -->
            </div>
            
            <!-- Formulário de Login -->
            <form id="loginForm" action="auth.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="mb-3">
                    <label for="loginEmail" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="loginEmail" name="email" placeholder="Seu e-mail" required>
                </div>
                <div class="mb-3">
                    <label for="loginPassword" class="form-label">Senha</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Sua senha" required>
                        <span class="password-toggle" onclick="togglePassword('loginPassword', 'loginToggleIcon')">
                            <i id="loginToggleIcon" class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <button type="submit" class="btn btn-auth">Entrar</button>
            </form>
            
            <!-- Formulário de Cadastro -->
            <form id="registerForm" action="auth.php" method="POST" style="display: none;">
                <input type="hidden" name="action" value="register">
                <div class="mb-3">
                    <label for="registerName" class="form-label">Nome Completo</label>
                    <input type="text" class="form-control" id="registerName" name="name" placeholder="Seu nome completo" required>
                </div>
                <div class="mb-3">
                    <label for="registerEmail" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="registerEmail" name="email" placeholder="Seu e-mail" required>
                </div>
                <div class="mb-3">
                    <label for="registerPassword" class="form-label">Senha</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="registerPassword" name="password" placeholder="Crie uma senha" required>
                        <span class="password-toggle" onclick="togglePassword('registerPassword', 'registerToggleIcon')">
                            <i id="registerToggleIcon" class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="registerConfirmPassword" class="form-label">Confirmar Senha</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="registerConfirmPassword" name="confirm_password" placeholder="Confirme sua senha" required>
                        <span class="password-toggle" onclick="togglePassword('registerConfirmPassword', 'confirmToggleIcon')">
                            <i id="confirmToggleIcon" class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <button type="submit" class="btn btn-auth">Cadastrar</button>
            </form>
        </div>
        
        <div class="auth-footer">
            <p id="showLogin" style="display: none;">Já tem uma conta? <span class="auth-switch">Faça login</span></p>
            <p id="showRegister">Não tem uma conta? <span class="auth-switch">Cadastre-se</span></p>
        </div>
    </div>

    <script>
        // Função para voltar para a página inicial
        function goToIndex() {
            window.location.href = 'index.html';
        }

        // Função para mostrar mensagens
        function showMessage(type, message) {
            const alertElement = document.getElementById(type + 'Alert');
            alertElement.innerHTML = message;
            alertElement.style.display = 'block';
            
            // Adicionar classe para fade out após 3 segundos
            setTimeout(() => {
                alertElement.classList.add('fade-out');
            }, 3000);
            
            // Esconder completamente após a animação
            setTimeout(() => {
                alertElement.style.display = 'none';
                alertElement.classList.remove('fade-out');
            }, 5000);
        }

        // Função para alternar entre login e cadastro
        function switchToLogin() {
            document.getElementById('loginForm').style.display = 'block';
            document.getElementById('registerForm').style.display = 'none';
            document.getElementById('showLogin').style.display = 'none';
            document.getElementById('showRegister').style.display = 'block';
        }

        function switchToRegister() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('registerForm').style.display = 'block';
            document.getElementById('showLogin').style.display = 'block';
            document.getElementById('showRegister').style.display = 'none';
        }

        // Adicionar event listeners para os switches
        document.querySelectorAll('.auth-switch').forEach(item => {
            item.addEventListener('click', event => {
                if (document.getElementById('loginForm').style.display === 'none') {
                    switchToLogin();
                } else {
                    switchToRegister();
                }
            });
        });

        // Função para mostrar/ocultar senha
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Verificar parâmetros da URL (para simular o comportamento PHP)
        function checkUrlParams() {
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            const registered = urlParams.get('registered');
            
            if (error) {
                if (error === 'invalid') {
                    showMessage('error', 'E-mail ou senha incorretos!');
                } else if (error === 'exists') {
                    showMessage('error', 'Este e-mail já está cadastrado!');
                } else if (error === 'password_mismatch') {
                    showMessage('error', 'As senhas não coincidem!');
                } else if (error === 'not_exists') {
                    showMessage('error', 'Essa conta não existe!');
                }
            }
            
            if (registered) {
                showMessage('success', 'Cadastro realizado com sucesso! Faça login para continuar.');
            }
        }

        // Verificar parâmetros da URL ao carregar a página
        window.onload = checkUrlParams;
    </script>
</body>
</html>