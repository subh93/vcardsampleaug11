<footer class="main-footer">
    <strong>Copyright &copy; {{date('Y')}} Maviator</strong> All rights reserved.
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js" integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8=" crossorigin="anonymous">
</script>
<script>
  
     $('#group').change(function() {
        var id = $(this).val();
        $.ajax({
            url: "{{ route('switchgroup') }}",
            type: 'get',
            data: {
                id: id
            },
            success: function(response) {
                if (response == 'success') {
                    location.reload();
                }

            }
        });
    });

    $(function() {
        //Initialize Select2 Elements
        $('.select2').select2({
            // minimumInputLength: 1,
            //   placeholder: "Select city/State"
        })
        //Initialize Select2 Elements
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        })
        $("#mytags").attr(
            "data-placeholder", "  Please Enter tags"
        );
        $('#mytags').select2({
            tags: true,
            tokenSeparators: [",", "\n"]
        });
    });
</script>