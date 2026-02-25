@extends('layouts.app')
@section('content')

<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-4">

<h2 class="text-xl font-semibold mb-4 text-center">
 Asisten Edukatif Jaringan
</h2>

<div id="chatBox"
 class="h-96 overflow-y-auto border p-3 mb-3 rounded">

</div>

<div class="flex gap-2">
 <input id="msg"
  class="flex-1 border rounded px-3 py-2"
  placeholder="Ketik pertanyaan...">

 <button onclick="send()"
  class="bg-blue-600 text-white px-4 rounded">
  Kirim
 </button>
</div>

</div>

<script>
function send(){
 let input = msg.value;
 if(!input) return;

 chatBox.innerHTML += `
  <div class="text-right mb-2">
   <span class="bg-blue-100 px-3 py-1 rounded inline-block">
    ${input}
   </span>
  </div>`;

 fetch('/chat/send',{
  method:'POST',
  headers:{
   'Content-Type':'application/json',
   'X-CSRF-TOKEN':'{{ csrf_token() }}'
  },
  body:JSON.stringify({message:input})
 })
 .then(r=>r.json())
 .then(d=>{
  chatBox.innerHTML += `
   <div class="text-left mb-2">
    <span class="bg-gray-200 px-3 py-1 rounded inline-block">
     ${d.reply}
    </span>
   </div>`;
  msg.value="";
 });
}
</script>

@endsection
