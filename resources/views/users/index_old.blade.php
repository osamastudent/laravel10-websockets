<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- boot5 cdn -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <title>Users</title>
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
    <table class="table">
      <thead>
        <tr>
          <th scope="col">SN</th>
          <th scope="col">Name</th>
          <th scope="col">Email</th>

        </tr>
      </thead>
      <tbody>
        @foreach ($users as $user )
        <tr data-bs-toggle="modal" data-bs-target="#staticBackdrop-{{$user->id}}" style="cursor: pointer;"">
      <th scope=" row">{{ $loop->iteration }}</th>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>

        </tr>
        @endforeach
      </tbody>
    </table>


    <!-- Modal -->
    @foreach ($users as $user )
    <div class="modal fade" id="staticBackdrop-{{$user->id}}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="staticBackdropLabel">{{ $user->name }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" id="chat_section_{{ $user->id }}" style="max-height:400px; min-height:300px; overflow:auto">

            @foreach ($messages->filter(function ($msg) use ($user) {
            return (
            ($msg->sender_id === auth()->id() && $msg->receiver_id === $user->id) ||
            ($msg->sender_id === $user->id && $msg->receiver_id === auth()->id())
            );
            }) as $msg)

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

          <div class="modal-footer">

            <div class="input-group">
              <input type="hidden" name="receiver_id" class="receiver_id" value="{{ $user->id }}">
              <input type="text" name="message" class="message form-control" placeholder="Enter...">
              <button type="button" class="btn btn-success" onclick="sendMessage(this)">Send</button>
            </div>



          </div>
        </div>
      </div>
    </div>
    @endforeach

  </div>


  @vite('resources/js/app.js')


  <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>


  <script>
    // ✅ Attach Enter key listener when DOM is ready

    $(document).ready(function() {
      $('.message').on('keypress', function(e) {
        if (e.which === 13 && !e.shiftKey) {
          e.preventDefault();
          sendMessage();
          $(".message").val('');
        }
      });
    });

    function sendMessage(button) {
      var inputGroup = $(button).closest('.input-group');
      var message = inputGroup.find('.message').val();
      var receiver_id = inputGroup.find('.receiver_id').val();

      $.ajax({
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        type: "POST",
        url: "{{ route('storeMessage') }}",
        data: {
          receiver_id: receiver_id,
          message: message,
        },
        success: function(data) {
          // console.log(data);
          console.log("success");
          inputGroup.find('.message').val('');
        }
      });
    }

    setTimeout(() => {
      Echo.channel('MessagesChannel').listen('MessageEvent', (e) => {
        console.log(e); // optional debug log

        const currentUserId = {
          {
            auth() - > id()
          }
        };
        const isSender = e.sender_id == currentUserId;

        // Identify the other user involved in the chat
        const otherUserId = isSender ? e.receiver_id : e.sender_id;

        // Create the target chat box ID
        const chatBoxId = '#chat_section_' + otherUserId;

        // Determine the alignment/style
        const alignmentClass = isSender ?
          'text-start float-end bg-success text-white ms-auto' :
          'text-start float-start bg-light me-auto';

        // Construct the new message HTML
        const newMessage = `
            <div class="message-show w-75 p-2 mb-2 rounded ${alignmentClass}">
                <small><strong>${isSender ? 'You' : 'User ' + e.sender_id}</strong></small>
                <p class="mb-0">${e.message}</p>
            </div>
        `;

        // Append the message to the correct chat box
        $(chatBoxId).append(newMessage);
      });
    }, 100);
  </script>
</body>

</html>
</body>

</html>