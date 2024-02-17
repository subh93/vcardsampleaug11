<script src="{{asset('vcard/js/jquery-3.6.0.min.js')}}"></script>
<script src="{{asset('vcard/js/vcard.js')}}"></script>
<script src="{{asset('vcard/js/vcard-qrcode.js')}}"></script>
<script src="{{asset('vcard/js/swiper-bundle.min.js')}}"></script>
<script src="{{asset('vcard/js/gallery.js')}}"></script>
<script src="{{asset('vcard/js/script.js')}}"></script>
<script src="{{asset('vcard/js/bootstrap.min.js')}}"></script>
<script src="{{asset('vcard/js/v-card.js')."?v=".AST_VRSN}}"></script>
<script src="{{asset('vcard/js/float-btn.js')."?v=".AST_VRSN}}"></script>
<script>
    $(".nav-tabs .nav-item .nav-link").click(function() {
        $(".nav-tabs .nav-item .nav-link").removeClass('active');
    });
    function validateForm(curr){
        if($(curr).closest('form').valid()){
            $(curr).closest('form').submit();
        } else {
            return false;
        }
    }
</script>
