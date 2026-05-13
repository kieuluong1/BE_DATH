<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    @vite('resources/js/app.js')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>

    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f0f2f5;
        }

        .chat-container {
            height: 100vh;
            display: flex;
            flex-direction: column;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .chat-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .chat-header .user-info {
            display: flex;
            align-items: center;
        }

        .chat-header .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 12px;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #f8f9fa;
            scroll-behavior: smooth;
        }

        .message {
            display: flex;
            margin-bottom: 15px;
            animation: fadeInUp 0.3s ease;
        }

        .message.sent {
            flex-direction: row-reverse;
        }

        .message.received {
            flex-direction: row;
        }

        .message-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            margin: 0 8px;
            flex-shrink: 0;
        }

        .message-content {
            max-width: 70%;
            position: relative;
        }

        .message-bubble {
            padding: 12px 16px;
            border-radius: 18px;
            word-wrap: break-word;
            position: relative;
        }

        .message.sent .message-bubble {
            background: linear-gradient(135deg, #0084ff, #0066cc);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .message.received .message-bubble {
            background: #e4e6ea;
            color: #050505;
            border-bottom-left-radius: 4px;
        }

        .message-time {
            font-size: 11px;
            color: #65676b;
            margin-top: 4px;
            text-align: center;
        }

        .message.sent .message-time {
            text-align: right;
        }

        .message.received .message-time {
            text-align: left;
        }

        .chat-input {
            padding: 20px;
            background: white;
            border-top: 1px solid #e4e6ea;
            border-radius: 0 0 8px 8px;
        }

        .input-group {
            position: relative;
        }

        .form-control {
            border-radius: 20px;
            border: 1px solid #ced4da;
            padding: 12px 50px 12px 20px;
            resize: none;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #0084ff;
            box-shadow: 0 0 0 2px rgba(0, 132, 255, 0.25);
        }

        .send-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: #0084ff;
            border: none;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .send-btn:hover {
            background: #0066cc;
            transform: translateY(-50%) scale(1.05);
        }

        .send-btn:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            transform: translateY(-50%) scale(1);
        }

        .online-indicator {
            width: 12px;
            height: 12px;
            background: #42b883;
            border-radius: 50%;
            position: absolute;
            bottom: 2px;
            right: 2px;
            border: 2px solid white;
            animation: pulse 2s infinite;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(66, 184, 131, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(66, 184, 131, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(66, 184, 131, 0);
            }
        }

        .typing-indicator {
            display: flex;
            align-items: center;
            padding: 10px 16px;
            background: #e4e6ea;
            border-radius: 18px;
            margin: 10px 0;
            width: fit-content;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #65676b;
            margin: 0 2px;
            animation: typingAnimation 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) {
            animation-delay: -0.32s;
        }

        .typing-dot:nth-child(2) {
            animation-delay: -0.16s;
        }

        @keyframes typingAnimation {

            0%,
            80%,
            100% {
                transform: scale(0);
                opacity: 0.5;
            }

            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @media (max-width: 768px) {
            .chat-container {
                height: 100vh;
                border-radius: 0;
            }

            .chat-header {
                border-radius: 0;
            }

            .message-content {
                max-width: 85%;
            }
        }
    </style>
</head>

<body>
    <div id="app" class="container-fluid p-3">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="chat-container">
                    <!-- Chat Header -->
                    <div class="chat-header">
                        <div class="user-info">
                            <div class="position-relative">
                                <img :src="currentUser.avatar" :alt="currentUser.name" class="avatar">
                                <div class="online-indicator"></div>
                            </div>
                            <div>
                                <h6 class="mb-0">@{{ currentUser.name }}</h6>
                                <small class="opacity-75">
                                    <i class="fas fa-circle text-success me-1" style="font-size: 8px;"></i>
                                    Đang hoạt động
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Messages Container -->
                    <div class="chat-messages" ref="messagesContainer">
                        <div v-for="message in messages" v-bind:key="message.id"
                            v-bind:class="['message', message.type]">

                            <img v-bind:src="message.avatar" v-bind:alt="message.sender" class="message-avatar">

                            <div class="message-content">
                                <div class="message-bubble">
                                    @{{ message.text }}
                                </div>
                                <div class="message-time">
                                    @{{ formatTime(message.timestamp) }}
                                </div>
                            </div>
                        </div>

                        <!-- Typing Indicator -->
                        <div v-if="isTyping" class="message received">
                            <img :src="otherUser.avatar" :alt="otherUser.name" class="message-avatar">
                            <div class="typing-indicator">
                                <div class="typing-dot"></div>
                                <div class="typing-dot"></div>
                                <div class="typing-dot"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Input Area -->
                    <div class="chat-input">
                        <div class="input-group">
                            <input v-model="newMessage" v-on:keyup.enter="sendMessage" @input="handleTyping" :placeholder="'Nhập tin nhắn cho ' + otherUser.name + '...'"
                                class="form-control" rows="1" :disabled="isSending">

                            <button @click="sendMessage" class="send-btn">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.9.0/axios.min.js"></script>
    <script>
        $(document).ready(function() {
            new Vue({
                el: '#app',
                data: {
                    currentUser: {
                        id: 1,
                        name: 'Bạn',
                        avatar: 'https://cdn-icons-png.flaticon.com/512/219/219983.png'
                    },
                    otherUser: {
                        id: 2,
                        name: 'Nguyễn Văn A',
                        avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop&crop=face'
                    },
                    messages: [{
                            id: 1,
                            text: 'Chào bạn! Bạn có khỏe không?',
                            sender: 'Nguyễn Văn A',
                            type: 'received',
                            avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop&crop=face',
                            timestamp: new Date(Date.now() - 300000)
                        },
                        {
                            id: 2,
                            text: 'Chào bạn! Mình khỏe, cảm ơn bạn nhé 😊',
                            sender: 'Bạn',
                            type: 'sent',
                            avatar: 'https://cdn-icons-png.flaticon.com/512/219/219983.png',
                            timestamp: new Date(Date.now() - 240000)
                        },
                    ],
                    newMessage: '',
                    isSending: false,
                    isTyping: false,
                    typingTimeout: null,
                    lastActivity: new Date()
                },

                mounted() {
                    const path = window.location.pathname; // "/message/2"
                    const parts = path.split('/'); // ["", "message", "2"]
                    const id = parts[2]; // "2"
                    this.currentUser.id = id;
                    this.otherUser.id = id == 1 ? 2 : 1;
                    this.$nextTick(() => {
                        this.scrollToBottom();
                    });

                    const textarea = this.$el.querySelector('textarea');
                    window.Echo.channel('chat_ban_be_1')
                        .listen('.chatBanBe', (data) => {
                            console.log(data);
                            if (data.id_gui == this.currentUser.id) {
                                return;
                            }
                            this.messages.push({
                                id: Date.now(),
                                text: data.message,
                                sender: this.otherUser.name,
                                type: 'received',
                                avatar: this.otherUser.avatar,
                                timestamp: new Date(),
                                id_gui: data.id_gui
                            });
                        });
                },

                beforeDestroy() {
                    if (this.typingTimeout) {
                        clearTimeout(this.typingTimeout);
                    }
                },

                computed: {
                    canSend() {
                        return this.newMessage.trim().length > 0 && !this.isSending;
                    }
                },

                methods: {
                    sendMessage() {
                        var payload = {
                            message : this.newMessage,
                            id_gui  : this.currentUser.id,
                        }
                        axios.post('/api/send-message', payload)
                             .then(response => {
                                this.messages.push({
                                    id: Date.now(),
                                    text: this.newMessage,
                                    sender: this.currentUser.name,
                                    type: 'sent',
                                    avatar: this.currentUser.avatar,
                                    timestamp: new Date()
                                });
                                this.newMessage = '';
                                this.isSending = false;
                                this.scrollToBottom();
                                this.lastActivity = new Date();
                                this.isTyping = false;
                             })
                    },
                    handleTyping() {
                        const textarea = event.target;
                        textarea.style.height = 'auto';
                        textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
                    },

                    scrollToBottom() {
                        const container = this.$refs.messagesContainer;
                        container.scrollTop = container.scrollHeight;
                    },

                    formatTime(timestamp) {
                        return moment(timestamp).format('HH:mm');
                    },
                },


            });
        })
    </script>
</body>

</html>
