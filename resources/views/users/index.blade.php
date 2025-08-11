<x-app-layout>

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
  $(document).ready(function() {
    $('.message').on('keypress', function(e) {
      if (e.which === 13 && !e.shiftKey) {
        e.preventDefault();
        sendMessage(null, this); // 👈 Just call function, rest is handled inside
      }
    });
  });

  function sendMessage(button = null, inputElement = null) {
    var inputGroup;

    if (button) {
      inputGroup = $(button).closest('.input-group');
    } else if (inputElement) {
      inputGroup = $(inputElement).closest('.input-group');
    } else {
      return;
    }

    var message = inputGroup.find('.message').val();
    var receiver_id = inputGroup.find('.receiver_id').val();

    if (message.trim() === "") return;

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
        console.log("ajax success");
        inputGroup.find('.message').val(''); // ✅ Clear input here
      }
    });
  }
</script>


<script>
  $(document).ready(function () {
    Echo.private('broadcastMessage')
      .listen('.getChatMessage', (data) => {
        console.log("Broadcast received:", data);

        // Get sender & receiver IDs from data
        let chat = data.chat;
        let isSender = chat.sender_id === {{ auth()->id() }};

        // Dynamic receiver's modal/chat box
        let chatBoxId = isSender ? chat.receiver_id : chat.sender_id;

        let alignmentClass = isSender
          ? 'text-start float-end bg-success text-white ms-auto'
          : 'text-start float-start bg-light me-auto';

        let html = `
          <div class="message-show w-75 p-2 mb-2 rounded ${alignmentClass}">
            <small><strong>${isSender ? 'You' : chat.sender.name}</strong></small>
            <p class="mb-0">${chat.message}</p>
          </div>
        `;

        // Append to the correct modal body
        $("#chat_section_" + chatBoxId).append(html);
      });
  });
</script>


</x-app-layout>