$(document).ready(function () {
    
    var r = $("#cname").val(),
        e = $("#ctele").val(),
        n = $("#cemail").val(),
        a = $("#cadrs").val(),
        ic = $('#imgicon').val();

     var val = vCard.create(vCard.Version.FOUR)
             val.addFormattedname(r)
             val.addPhone(e, vCard.Type.CELL)
             val.addEmail(n, vCard.Type.HOME)
             val.addAddress(a, vCard.Type.HOME)

             var link = vCard.export(val, 'Contact', false,ic,'float-right imgA')
             document.getElementById("vcard").appendChild(link)
});