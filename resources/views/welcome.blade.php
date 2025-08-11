<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Websockets Test</title>
    @vite('resources/js/app.js')
</head>

<body>

    <h1>welcome to my chat</h1>
    <button onclick="fireEvent()">click</button>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>


    <script>
        function fireEvent() {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                type: "POST",
                url: "{{ route('broadCastChat') }}",
                success: function(data) {
                    console.log(data);
                }
            });
        }

        setTimeout(() => {
            Echo.channel('chatMessage')
                .listen('chat', (data) => {
                    console.log(data);
                });
        }, 100);
    </script>
</body>

</html>