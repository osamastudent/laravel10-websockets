<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- boot5 cdn -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <title>chat form</title>
  <style>
.message-show {
  max-width: 90%;
  clear: both;
      width: auto !important;
}
</style>

</head>

<body>
  <div class="container mt-5">
    <div class="card w-50 mx-auto">
      <div class="card-header">
        <h5 class="card-title">Chat Window</h5>
      </div>
     <div class="card-body" id="chat_section" style="min-height:300px; max-height:400px; overflow-y:auto;">
  @foreach ($messages as $msg)
    @php
        $isSender = $msg->sender_id == auth()->id();
        $alignmentClass = $isSender
            ? 'text-start float-end bg-success text-white ms-auto'
            : 'text-start float-start bg-light me-auto';
    @endphp

    <div class="message-show w-75 p-2 mb-2 rounded {{ $alignmentClass }}">
        <small>
            <strong>
                {{ $isSender ? 'You' : ($msg->sender->name ?? 'Unknown') }}
            </strong>
        </small>
        <p class="mb-0">{{ $msg->message }}</p>
    </div>
@endforeach

</div>


      <div class="card-footer">

        <div class="input-group">
          <input type="hidden" name="name" id="name" value="affan" class="form-control" placeholder="Enter....">
          <input type="text" name="message" id="message" class="form-control" placeholder="Enter....">

          <button type="submit" class="btn btn-success" onclick="sendMessage()">Send</button>
        </div>
      </div>

    </div>
  </div>

  @vite('resources/js/app.js')


  <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>


  <script>

  // ✅ Attach Enter key listener when DOM is ready

     $(document).ready(function () {
    $('#message').on('keypress', function (e) {
      if (e.which === 13 && !e.shiftKey) {
        e.preventDefault(); // Prevent newline (if textarea used)
        sendMessage(); // Trigger send

        $("#message").val('');
      }
    });
  });

    function sendMessage() {
      
      var name = $("#name").val();
      var message = $("#message").val();
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        type: "POST",
        url: "{{ route('chatStore') }}",
        data: {
          name: name,
          message: message,
        },
        success: function(data) {
          // console.log(data);
          console.log("success");
          $("#message").val('');
        }
      });
    }

    setTimeout(() => {
  Echo.channel('chatMessage').listen('chat', (e) => {
    console.log(e);

    const currentUserId = {{ auth()->id() }};

    const isSender = e.user_id == currentUserId;

    const alignmentClass = isSender ? 'text-start float-end bg-success text-white ms-auto' : 'text-start float-start bg-light me-auto';

    const newMessage = `<div class="message-show w-75 p-2 mb-2 rounded ${alignmentClass}">
        {{-- - // <small><strong>${e.username}</strong></small>  --}}
        <small><strong>You</strong></small>
        <p class="mb-0">${e.messagge}</p>
      </div>
    `;

    $("#chat_section").append(newMessage);
  });
}, 100);


    // setTimeout(() => {
    //   Echo.channel('chatMessage').listen('chat', (data) => {
    //     console.log(data);

    //     var newMessage = `
    //     <div class="message-show w-75 bg-warning flaot-end">
    //     <p>${data.username}</p>
    //     <p>${data.messagge}</p>
    //     </div>
    //         `;

    //     $("#chat_section").append(newMessage);
    //   });
      
    // }, 100);
  </script>
</body>

</html>