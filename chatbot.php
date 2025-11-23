<?php




const ADMIN_KEY = "CHANGE_THIS_KEY"; 


if (!isset($_SESSION['kb'])) {
    $_SESSION['kb'] = [

        
        ["q" => "hello", "a" => "Hello! Welcome to City Hospital. How may I help you today?"],
        ["q" => "hi", "a" => "Hi! How can I assist you?"],
        ["q" => "how are you", "a" => "I’m doing great, thank you! How can I help you today at City Hospital?"],

        
        ["q" => "appointment", "a" => "To book an appointment, please provide the doctor's name and your preferred date/time."],
        ["q" => "book doctor", "a" => "Sure. Please provide the doctor’s name and your preferred date/time."],
        ["q" => "cancel appointment", "a" => "To cancel an appointment, please call +92-XXX-XXXXXXX or visit the reception desk."],
        ["q" => "reschedule", "a" => "To reschedule, provide the doctor’s name and new preferred time."],

        
        ["q" => "doctors", "a" => "We have specialists in Cardiology, Orthopedics, Pediatrics, Gynecology, Neurology, and more. Please mention the department you need."],
        ["q" => "doctor timings", "a" => "Doctors are available Mon–Sat. Please specify the doctor’s name or department for exact timings."],
        ["q" => "which doctor", "a" => "Please tell me your health issue and I will suggest the right department."],

        // Fees & Payments
        ["q" => "fees", "a" => "General OPD consultation starts at PKR 1500. Specialist fees may vary."],
        ["q" => "payment methods", "a" => "We accept cash, credit/debit cards, and health insurance."],
        ["q" => "insurance", "a" => "We accept most insurance providers. Please confirm your provider at the billing desk."],

        // Emergency
        ["q" => "emergency", "a" => "Our Emergency Department is open 24/7. Please call +92-XXX-XXXXXXX or come directly to the ER."],
        ["q" => "ambulance", "a" => "Our ambulance service is available 24/7. Please call +92-XXX-XXXXXXX."],

        // Hospital Info
        ["q" => "location", "a" => "Health care hospital is located at Main clifton, karachi."],
        ["q" => "contact", "a" => "You can reach us at +92-XXX-XXXXXXX or email info@Healthcarehospital.com."],
        ["q" => "visiting hours", "a" => "Patient visiting hours are 4:00 PM – 7:00 PM daily."],
        ["q" => "admission", "a" => "For admission, please visit the Admission Desk with the doctor’s recommendation slip."],
        ["q" => "discharge process", "a" => "Discharge is processed once the doctor approves and billing is cleared. The process usually takes 1–2 hours."],

        // Labs & Pharmacy
        ["q" => "lab reports", "a" => "Lab reports can be collected at the Pathology Desk or downloaded online with your patient ID."],
        ["q" => "pharmacy", "a" => "Our pharmacy is open 24/7 next to the main reception."],
        ["q" => "tests", "a" => "We provide blood tests, X-rays, MRI, CT scans, ultrasound, and more. Please specify your required test."],

        // Special Cases
        ["q" => "covid", "a" => "COVID-19 testing is available in the Diagnostics Department. Vaccination is available Mon–Fri, 9 AM – 5 PM."],
        ["q" => "icu", "a" => "ICU visits are limited to immediate family. Timings: 12 PM – 1 PM & 6 PM – 7 PM."],
        ["q" => "maternity", "a" => "Our maternity ward is equipped with modern delivery rooms and neonatal ICU support. Please ask for Gynecology Department timings."],

        // General Help
        ["q" => "timings", "a" => "Our hospital operates 24/7. OPD timings are 9 AM – 9 PM (Mon–Sat)."],
        ["q" => "services", "a" => "We provide OPD, Emergency, Pharmacy, Laboratory, Radiology, ICU, Surgery, and Maternity services."],
        ["q" => "rooms", "a" => "We have General, Semi-private, and Private rooms. Charges vary per room type."],
        ["q" => "canteen", "a" => "Yes, we have a cafeteria located on the ground floor. Open 8 AM – 10 PM daily."],
         ["q" => "I need appointment", "a" => "you can visit doctors page and make appointment"],
    ];
}

// ---------------- HELPER FUNCTIONS ----------------
function sanitize($s){ return mb_strtolower(trim(strip_tags($s)), 'UTF-8'); }
function best_match($input, $pairs){
    $input_s = sanitize($input);
    foreach($pairs as $p){
        $q = sanitize($p['q']);
        if ($q === $input_s) return $p['a']; // exact match
        if (mb_strpos($input_s, $q) !== false) return $p['a']; // contains
    }
    return null;
}

// ---------------- API ----------------
$action = $_GET['action'] ?? '';
if ($action === "ask" && $_SERVER['REQUEST_METHOD']==="POST"){
    header("Content-Type: application/json; charset=utf-8");
    $body = json_decode(file_get_contents("php://input"), true);
    $msg = trim($body['message'] ?? "");

    if ($msg===""){ echo json_encode(["ok"=>false,"error"=>"Empty"]); exit; }

    $answer = best_match($msg, $_SESSION['kb']);
    if (!$answer){
        $answer = "Sorry, I don't know that yet. Please ask about appointments, fees, doctors, or hospital services.";
    }

    $_SESSION['chat'][] = ["role"=>"user","text"=>$msg,"time"=>time()];
    $_SESSION['chat'][] = ["role"=>"bot","text"=>$answer,"time"=>time()];

    echo json_encode(["ok"=>true,"reply"=>$answer,"history"=>$_SESSION['chat']??[]]);
    exit;
}

// ---------------- FRONTEND ----------------
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title>Hospital Chatbot</title>
<style>
body { font-family: Arial, sans-serif; }
#chatToggle {position:fixed;bottom:20px;right:20px;padding:12px 18px;background:#0b84ff;color:#fff;border:none;border-radius:50px;cursor:pointer;}
.chat-wrap { display:none; position:fixed; bottom:80px; right:20px; width:320px; max-width:90%; border:1px solid #ddd; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,.06); overflow:hidden; font-family:Arial; background:#fff;}
.chat-header { padding:12px; background:#0b84ff; color:#fff; font-weight:600; }
.chat-body { height:300px; overflow:auto; padding:12px; background:#fafafa; }
.msg { margin-bottom:10px; }
.msg.user { text-align:right; }
.bubble { display:inline-block; padding:8px 12px; border-radius:12px; max-width:85%; }
.bubble.user { background:#0b84ff; color:#fff; border-bottom-right-radius:4px; }
.bubble.bot { background:#fff; color:#111; border:1px solid #eee; border-bottom-left-radius:4px; }
.chat-footer { padding:8px; border-top:1px solid #eee; display:flex; gap:8px; background:#fff; }
.chat-footer input { flex:1; padding:8px; border-radius:6px; border:1px solid #ddd; }
.chat-footer button { padding:8px 12px; border-radius:6px; border:0; background:#0b84ff; color:#fff; cursor:pointer; }
</style>
</head>
<body>

<!-- Toggle Button -->
<button id="chatToggle">💬 Chat</button>

<!-- Chat Window -->
<div class="chat-wrap" id="chat">
  <div class="chat-header">City Hospital Assistant</div>
  <div class="chat-body" id="chatBody"></div>
  <div class="chat-footer">
    <input id="msg" type="text" placeholder="Type your message..." />
    <button id="send">Send</button>
  </div>
</div>

<script>
const api = "<?=basename(__FILE__)?>";
const chatBody = document.getElementById("chatBody");
const input = document.getElementById("msg");
const send = document.getElementById("send");
const chatBox = document.getElementById("chat");
const toggle = document.getElementById("chatToggle");

toggle.onclick=()=>{ chatBox.style.display = chatBox.style.display==="flex"?"none":"flex"; chatBox.style.flexDirection="column"; };

function addMessage(text, who){
  const div=document.createElement("div");
  div.className="msg "+(who==="user"?"user":"bot");
  const bubble=document.createElement("span");
  bubble.className="bubble "+(who==="user"?"user":"bot");
  bubble.textContent=text;
  div.appendChild(bubble);
  chatBody.appendChild(div);
  chatBody.scrollTop=chatBody.scrollHeight;
}

async function askServer(message){
  addMessage(message,"user");
  const res=await fetch(api+"?action=ask",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({message})});
  const data=await res.json();
  if(data.ok){ addMessage(data.reply,"bot"); } else { addMessage("Error: "+(data.error||"server error"),"bot"); }
}

send.onclick=()=>{ const v=input.value.trim(); if(!v)return; input.value=""; askServer(v); };
input.addEventListener("keydown",(e)=>{ if(e.key==="Enter") send.click(); });

// Welcome
addMessage("Hi — I’m your assistant. Ask about appointments, fees, doctors, or hospital services.","bot");
</script>
</body>
</html>
