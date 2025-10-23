<div id="chatbot-container">

    <button id="chatbot-toggle" class="chatbot-toggle" aria-label="Abrir chat">
        <i class="fas fa-comments"></i>
        <span class="chat-badge" id="chat-badge">1</span>
    </button>

    <div id="chatbot-window" class="chatbot-window">
        <div class="chatbot-header">
            <div class="d-flex align-items-center">
                <div class="chatbot-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div>
                    <h6 class="mb-0">Asistente Virtual</h6>
                    <small class="text-success"><i class="fas fa-circle"></i> En línea</small>
                </div>
            </div>
            <button id="chatbot-close" class="btn-close btn-close-white" aria-label="Cerrar"></button>
        </div>

        <div id="chatbot-messages" class="chatbot-messages">
            <div class="message bot-message">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="message-content">
                    <p>¡Hola! 👋 Soy tu asistente virtual. ¿En qué puedo ayudarte?</p>
                    <small class="message-time"><?php echo date('H:i'); ?></small>
                </div>
            </div>
        </div>

        <div id="chatbot-quick-options" class="chatbot-quick-options">
            <button class="quick-option-btn" data-action="eventos">
                <i class="fas fa-calendar-alt"></i> Ver eventos
            </button>
            <button class="quick-option-btn" data-action="comprar">
                <i class="fas fa-ticket-alt"></i> Comprar boletas
            </button>
            <button class="quick-option-btn" data-action="ayuda">
                <i class="fas fa-question-circle"></i> Ayuda
            </button>
            <button class="quick-option-btn" data-action="contacto">
                <i class="fas fa-envelope"></i> Contacto
            </button>
        </div>

        <div class="chatbot-input">
            <input type="text" id="chatbot-input-field" class="form-control" placeholder="Escribe tu mensaje..." autocomplete="off">
            <button id="chatbot-send" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<style>
#chatbot-container {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}

.chatbot-toggle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
    position: relative;
}

.chatbot-toggle:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 16px rgba(102, 126, 234, 0.6);
}

.chat-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.chatbot-window {
    position: absolute;
    bottom: 80px;
    right: 0;
    width: 380px;
    height: 550px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    display: none;
    flex-direction: column;
    overflow: hidden;
    animation: slideUp 0.3s ease;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.chatbot-window.show {
    display: flex;
}

.chatbot-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chatbot-avatar {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    font-size: 20px;
}

.chatbot-header h6 {
    color: white;
    font-weight: 600;
}

.chatbot-header small {
    font-size: 12px;
}

.chatbot-header small i {
    font-size: 8px;
    animation: blink 1.5s infinite;
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

/* Messages Area */
.chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 16px;
    background: #f8f9fa;
}

.message {
    display: flex;
    margin-bottom: 16px;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.message-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.bot-message .message-avatar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    margin-right: 8px;
}

.user-message {
    flex-direction: row-reverse;
}

.user-message .message-avatar {
    background: #28a745;
    color: white;
    margin-left: 8px;
}

.message-content {
    max-width: 75%;
}

.bot-message .message-content p {
    background: white;
    padding: 10px 14px;
    border-radius: 12px 12px 12px 4px;
    margin: 0;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

.user-message .message-content p {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 10px 14px;
    border-radius: 12px 12px 4px 12px;
    margin: 0;
}

.message-time {
    font-size: 11px;
    color: #6c757d;
    margin-top: 4px;
    display: block;
}

.chatbot-quick-options {
    padding: 12px;
    background: white;
    border-top: 1px solid #e9ecef;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.quick-option-btn {
    flex: 1 1 calc(50% - 8px);
    padding: 10px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.quick-option-btn:hover {
    background: #667eea;
    color: white;
    border-color: #667eea;
    transform: translateY(-2px);
}

.quick-option-btn i {
    font-size: 14px;
}

.chatbot-input {
    display: flex;
    padding: 12px;
    background: white;
    border-top: 1px solid #e9ecef;
}

.chatbot-input input {
    flex: 1;
    border: 1px solid #dee2e6;
    border-radius: 20px;
    padding: 10px 16px;
    font-size: 14px;
    outline: none;
}

.chatbot-input input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.chatbot-input button {
    margin-left: 8px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    cursor: pointer;
    transition: all 0.2s ease;
}

.chatbot-input button:hover {
    transform: scale(1.1);
}

.typing-indicator {
    display: flex;
    align-items: center;
    gap: 4px;
}

.typing-indicator span {
    width: 8px;
    height: 8px;
    background: #6c757d;
    border-radius: 50%;
    animation: typing 1.4s infinite;
}

.typing-indicator span:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-indicator span:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-10px); }
}

@media (max-width: 576px) {
    .chatbot-window {
        width: calc(100vw - 40px);
        height: 500px;
        bottom: 70px;
    }
}

.chatbot-messages::-webkit-scrollbar {
    width: 6px;
}

.chatbot-messages::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.chatbot-messages::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.chatbot-messages::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotWindow = document.getElementById('chatbot-window');
    const chatbotClose = document.getElementById('chatbot-close');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const chatbotInput = document.getElementById('chatbot-input-field');
    const chatbotSend = document.getElementById('chatbot-send');
    const chatBadge = document.getElementById('chat-badge');
    const quickOptions = document.querySelectorAll('.quick-option-btn');

    let isOpen = false;

    chatbotToggle.addEventListener('click', function() {
        isOpen = !isOpen;
        chatbotWindow.classList.toggle('show');
        if (isOpen) {
            chatbotInput.focus();
            chatBadge.style.display = 'none';
        }
    });

    // Close chat
    chatbotClose.addEventListener('click', function() {
        isOpen = false;
        chatbotWindow.classList.remove('show');
    });

    function sendMessage() {
        const message = chatbotInput.value.trim();
        if (message) {
            addMessage(message, 'user');
            chatbotInput.value = '';
            
            showTypingIndicator();
            
            setTimeout(() => {
                hideTypingIndicator();
                processMessage(message);
            }, 1000);
        }
    }

    chatbotSend.addEventListener('click', sendMessage);
    chatbotInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    quickOptions.forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.dataset.action;
            handleQuickAction(action);
        });
    });

    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${sender}-message`;
        
        const time = new Date().toLocaleTimeString('es-CO', { hour: '2-digit', minute: '2-digit' });
        
        messageDiv.innerHTML = `
            <div class="message-avatar">
                <i class="fas fa-${sender === 'bot' ? 'robot' : 'user'}"></i>
            </div>
            <div class="message-content">
                <p>${text}</p>
                <small class="message-time">${time}</small>
            </div>
        `;
        
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'message bot-message typing-message';
        typingDiv.innerHTML = `
            <div class="message-avatar">
                <i class="fas fa-robot"></i>
            </div>
            <div class="message-content">
                <p class="typing-indicator">
                    <span></span>
                    <span></span>
                    <span></span>
                </p>
            </div>
        `;
        chatbotMessages.appendChild(typingDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    function hideTypingIndicator() {
        const typing = chatbotMessages.querySelector('.typing-message');
        if (typing) typing.remove();
    }

    function processMessage(message) {
        const lowerMessage = message.toLowerCase();
        let response = '';

        // Respuestas basadas en palabras clave
        if (lowerMessage.includes('hola') || lowerMessage.includes('buenos') || lowerMessage.includes('buenas')) {
            response = '¡Hola! 😊 ¿En qué puedo ayudarte hoy?';
        } else if (lowerMessage.includes('evento') || lowerMessage.includes('eventos')) {
            response = 'Puedes ver todos nuestros eventos disponibles haciendo clic en "Eventos" en el menú principal. ¿Te gustaría que te muestre los eventos destacados?';
        } else if (lowerMessage.includes('comprar') || lowerMessage.includes('boleta') || lowerMessage.includes('ticket')) {
            response = 'Para comprar boletas: <br>1️⃣ Ve a la sección "Eventos"<br>2️⃣ Selecciona el evento que te interesa<br>3️⃣ Haz clic en "Comprar Boletas"<br>4️⃣ Elige la localidad y cantidad (máximo 10)<br>¿Necesitas ayuda con algún paso?';
        } else if (lowerMessage.includes('precio') || lowerMessage.includes('costo') || lowerMessage.includes('valor')) {
            response = 'Los precios varían según el evento y la localidad. Puedes ver los precios detallados en la página de cada evento. ¿Buscas algún evento en particular?';
        } else if (lowerMessage.includes('pago') || lowerMessage.includes('pagar')) {
            response = 'Aceptamos múltiples métodos de pago. Al realizar tu compra, podrás elegir entre tarjeta de crédito, débito y otros medios disponibles. 💳';
        } else if (lowerMessage.includes('cancelar') || lowerMessage.includes('devol')) {
            response = 'Para consultas sobre cancelaciones o devoluciones, por favor contacta con nuestro equipo de soporte a través de la sección de contacto. 📧';
        } else if (lowerMessage.includes('registro') || lowerMessage.includes('registrar') || lowerMessage.includes('cuenta')) {
            response = 'Para registrarte: <br>1️⃣ Haz clic en "Registrarse"<br>2️⃣ Completa el formulario con tus datos<br>3️⃣ ¡Y listo! Ya podrás comprar boletas. ¿Necesitas ayuda con el registro?';
        } else if (lowerMessage.includes('historial') || lowerMessage.includes('compras')) {
            response = 'Puedes ver tu historial de compras en tu panel de usuario. Solo ingresa a tu cuenta y selecciona "Historial de Compras". 📝';
        } else if (lowerMessage.includes('ayuda') || lowerMessage.includes('help')) {
            response = '¡Estoy aquí para ayudarte! 🤝<br>Puedo ayudarte con:<br>• Ver eventos disponibles<br>• Proceso de compra<br>• Crear tu cuenta<br>• Información sobre precios<br>¿Qué necesitas saber?';
        } else if (lowerMessage.includes('gracias')) {
            response = '¡De nada! 😊 Estoy aquí si necesitas algo más. ¡Que disfrutes tu evento!';
        } else if (lowerMessage.includes('contacto') || lowerMessage.includes('contactar')) {
            response = 'Puedes contactarnos a través de:<br>📧 Email: soporte@eventos.com<br>📱 Teléfono: +57 123 456 7890<br>¿Necesitas algo más?';
        } else {
            response = 'Interesante pregunta. Te recomiendo:<br>• Ver la sección de <a href="eventos.php">Eventos</a><br>• Consultar nuestras <a href="#">Preguntas Frecuentes</a><br>• O puedes elegir una de las opciones rápidas debajo. 👇';
        }

        addMessage(response, 'bot');
    }

    function handleQuickAction(action) {
        switch(action) {
            case 'eventos':
                addMessage('Ver eventos disponibles', 'user');
                setTimeout(() => {
                    addMessage('¡Genial! Te mostraré los eventos disponibles. <a href="eventos.php" class="btn btn-sm btn-primary mt-2">Ver Eventos</a>', 'bot');
                }, 500);
                break;
            case 'comprar':
                addMessage('¿Cómo comprar boletas?', 'user');
                setTimeout(() => {
                    addMessage('Para comprar boletas sigue estos pasos:<br>1️⃣ Explora nuestros <a href="eventos.php">eventos</a><br>2️⃣ Selecciona el que te guste<br>3️⃣ Elige localidad y cantidad<br>4️⃣ Completa tu compra 🎫', 'bot');
                }, 500);
                break;
            case 'ayuda':
                addMessage('Necesito ayuda', 'user');
                setTimeout(() => {
                    addMessage('¡Claro! Estoy aquí para ayudarte. 😊<br>Puedes preguntarme sobre:<br>• Eventos y precios<br>• Proceso de compra<br>• Registro de cuenta<br>• Métodos de pago<br>Solo escribe tu pregunta abajo. 👇', 'bot');
                }, 500);
                break;
            case 'contacto':
                addMessage('Información de contacto', 'user');
                setTimeout(() => {
                    addMessage('📞 Contáctanos:<br>📧 Email: soporte@eventos.com<br>📱 Teléfono: +57 123 456 7890<br>🕐 Horario: Lun-Vie 9am-6pm<br>¿Necesitas algo más?', 'bot');
                }, 500);
                break;
        }
    }
});
</script>
