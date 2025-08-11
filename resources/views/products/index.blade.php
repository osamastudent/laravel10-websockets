<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- boot5 cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <title>products</title>
</head>

<body>

    <div class="container">
        <h1>Products</h1>
        <div class="card">
            <div class="card-img">


            </div>
            <div class="card-body">
                <form action="{{ route('products.store') }}" id="form" enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="name" class="form-control mt-2">
                    <input type="file" name="image" class="form-control mt-2">
                    <input type="file" name="image2" class="form-control mt-2">
                    <input type="file" name="image3" class="form-control mt-2">
                    <input type="file" name="gallery_images[]" class="form-control mt-2" multiple>
                    <button type="submit" class="btn btn-success">Save</button>
                </form>
            </div>
        </div>

        <div class="card">
            <h5 class="text-center mt-2">All Products</h5>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <th>Name</th>
                            <th>Image</th>
                            <th>gallery Images</th>
                            <th>Action</th>
                        </tr>
                        {{-- -
                    <tbody>
                        @if($products->isEmpty())
                        <tr>
                            <td>No data Available</td>
                        </tr>
                        @else

                        @foreach ($products as $product)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td>
                                <img src="{{ asset('uploads/' . $product->image) }}" height="50" width="50">
                            </td>
                        </tr>


                        @endforeach
                        @endif
                    </tbody>
                    --}}

                    <tbody>
                        @if($products->isNotEmpty())


                            @foreach ($products as $product)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>
                                        {{ $product->image }}
                                        <img src="{{ asset('uploads/' . $product->image) }}" height="50" width="50">
                                    </td>
                                    <td>

                                        @php
                                            $explodeImages = explode(',', $product->gallery_images);
                                         @endphp

                                        @foreach($explodeImages as $images)
                                            <img src="{{ asset('uploads/' . $images) }}" height="50" width="50">
                                        @endforeach


                                    </td>
                                    <td><span class="btn" data-id="{{$product->id }}"
                                            data-url="{{ route('products.delete', $product->id) }}"
                                            onclick="deleteRecord(this)">Delete</span></td>

                                </tr>


                            @endforeach
                        @else
                            <tr class="text-center">
                                <td colspan="4">No data Available</td>
                            </tr>

                        @endif

                    </tbody>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- store -->
    <script>
        var form = document.getElementById("form");
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var formData = new FormData(form); // form se data lena

            $.ajax({
                url: "{{ route('products.store') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    if (response.success) {
                        alert("success");
                        document.getElementById("form").reset();
                        location.reload();

                    }

                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('AJAX error occurred.');
                }
            });
        });
    </script>

    <script>

        function deleteRecord(e) {
            var id = e.getAttribute('data-id');
            var url = e.getAttribute('data-url');
            alert(url);

            $.ajax({
                url: url,
                type: "GET",
                data: {
                    id: id,
                },
                success: function (response) {
                    alert("deleted successfully.");
                    location.reload();
                },
                error: function (response) {
                    alert("there is some error");
                }
            });

        }

    </script>



</body>

</html>