<div class="chatbot-container">

<div class="chatbot-button" onclick="toggleChat()">
💬
</div>

<div class="chatbot-box" id="chatbotBox">

<div class="chatbot-header">
Ammam Rice Assistant
</div>

<div class="chatbot-body" id="chatBody">
<p>Hello 👋</p>
<p>How can we help you today?</p>
</div>

<input
type="text"
placeholder="Ask a question..."
id="chatInput"
onkeydown="if(event.key==='Enter')sendMessage()"
>

</div>
</div>

<style>
.chatbot-container{
position:fixed;
bottom:25px;
right:25px;
z-index:9999;
}

.chatbot-button{
width:60px;
height:60px;
background:#6fbf3d;
color:white;
display:flex;
align-items:center;
justify-content:center;
border-radius:50%;
font-size:28px;
cursor:pointer;
box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.chatbot-box{
width:300px;
height:380px;
background:white;
border-radius:12px;
box-shadow:0 20px 40px rgba(0,0,0,.2);
display:none;
flex-direction:column;
overflow:hidden;
}

.chatbot-header{
background:#5a3e1b;
color:white;
padding:12px;
font-weight:bold;
}

.chatbot-body{
flex:1;
padding:12px;
overflow-y:auto;
font-size:14px;
}

#chatInput{
border:none;
border-top:1px solid #ddd;
padding:10px;
outline:none;
}

</style>

<script>

function toggleChat(){
let box=document.getElementById("chatbotBox");
box.style.display=box.style.display==="flex"?"none":"flex";
}

function sendMessage(){

let input=document.getElementById("chatInput");
let message=input.value.trim();
if(!message) return;

let body=document.getElementById("chatBody");

body.innerHTML+=`<p><b>You:</b> ${message}</p>`;

let reply="Please contact our team for more details.";

if(message.toLowerCase().includes("price"))
reply="Please check our products page for pricing.";

if(message.toLowerCase().includes("contact"))
reply="You can reach us via WhatsApp or our contact page.";

body.innerHTML+=`<p><b>Assistant:</b> ${reply}</p>`;

input.value="";
body.scrollTop=body.scrollHeight;
}

</script>