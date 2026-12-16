<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    @include('common.header')

    <div class="my-3">
        @yield('content')

        <div class="modal fade" id="deleteDialog" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" id="deleteForm" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <h5 id="deleteTitle"></h5>
                        <p class="mb-0 text-muted" id="deleteMessage"></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger" id="deleteButton">Delete</button>
                    </div>
                </form>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            document.getElementById('deleteDialog').addEventListener('show.bs.modal', function (e) {
                var b = e.relatedTarget;
                document.getElementById('deleteForm').action = b.dataset.action;
                document.getElementById('deleteTitle').textContent = b.dataset.title;
                document.getElementById('deleteMessage').textContent = b.dataset.message;
                document.getElementById('deleteButton').textContent = b.dataset.label || 'Delete';
            });
        </script>
    </div>
</body>
</html>