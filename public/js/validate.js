$(function () {
  $.validator.addMethod("regex", function (value, element, param) {
    return this.optional(element) || value.match(typeof param == 'string' ? new RegExp(param) : param);
  });
});

function addPermission(curr) {
  var _token      = $("input[name='_token']").val();
  var controller  = $(curr).closest('tr').find('.controller .value').html();
  var action      = $(curr).closest('tr').find('.action .value').html();
  var name        = $(curr).closest('tr').find('.name .value').val();
  var status      = $(curr).closest('tr').find('.status option:selected').val();
  var validate = true;

  if(name.trim() == "") {
    $(curr).closest('tr').find('.name .text-danger').html('Enter Permission Name.');
    validate = false;
  }

  if(status.trim() == "") {
    $(curr).closest('tr').find('.status .text-danger').html('Select Status.');
    validate = false;
  }

  if(validate) {
    $(curr).removeClass('btn-primary');
    $(curr).attr('disabled',true);
    $(curr).addClass('btn-info');
    $(curr).html('<i class="fa fa-spinner fa-spin"></i>Add');
    $(curr).closest('tr').find('.name .text-danger').html('');
    $(curr).closest('tr').find('.status .text-danger').html('');
    $(curr).closest('tr').find('.name .value').attr('readonly',true);
    $(curr).closest('tr').find('.status select').attr('disabled',true);
    $(curr).removeAttr('onclick');
    //after success
    $.ajax({
      url: paddurl,
      type: "POST",
      dataType: 'json',
      data: {_token:_token, controller: controller, action: action, display_name: name, status: status},
      success: function (data, textStatus, xhr) {
        $(curr).removeClass('btn-info');
        $(curr).addClass('btn-success');
        $(curr).html('<i class="fa fa-check"></i>Added');
      },
      error: function (data, textStatus, xhr) {
        $(curr).removeClass('btn-info');
        $(curr).removeAttr('disabled',true);
        $(curr).addClass('btn-primary');
        $(curr).html('<i class="fa fa-plus"></i>Add');
        $(curr).closest('tr').find('.name .text-danger').html('Name already exist in this controller');
        $(curr).closest('tr').find('.name .value').removeAttr('readonly');
        $(curr).closest('tr').find('.status select').removeAttr('disabled');
        $(curr).attr('onclick','addPermission(this)');
      }
    });
  }
  else {
    return false;
  }
}

function fetchLocationFromGmb(curr){
  var form = $(curr).closest('form');
  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      gmb_account:{
        required:true
      },
      company_id:{
        required:true
      },
      brand_id:{
        required:true
      },
      manager_id:{
        required:true
      }
    },
    messages: {
      gmb_account:{
        required:'Please Select GMB Account'
      },
      company_id:{
        required:'Please Select Company'
      },
      brand_id:{
        required:'Please Select Brand'
      },
      manager_id:{
        required:'Please Select Manager'
      }
    },
    submitHandler: function() {
      var submitBtn = $(form).find('.btn');
      submitBtn.attr('disabled',true);
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Fetching Stores...');
      var url = form.action;
      $.ajax({
        url:url,
        method:"POST",
        data:new FormData(form),
        dataType:'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          window.location.replace('social');
        }
      });
    }
  });
}

function addLocationOnGmb(curr){
  var form = $(curr).closest('form');
  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      gmb_account:{
        required:true
      },
      company_id:{
        required:true
      },
      brand_id:{
        required:true
      },
      manager_id:{
        required:true
      }
    },
    messages: {
      gmb_account:{
        required:'Please Select GMB Account'
      },
      company_id:{
        required:'Please Select Company'
      },
      brand_id:{
        required:'Please Select Brand'
      },
      manager_id:{
        required:'Please Select Manager'
      }
    },
    submitHandler: function() {
      var submitBtn = $(form).find('.btn');
      submitBtn.attr('disabled',true);
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Adding Stores...');
      var url = $(curr).attr('data-url');
      var formData = new FormData($(form)[0]);
      $.ajax({
        url:url,
        method:"POST",
        data:formData,
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          $('#gmb-stores-div').html(data);
        }
      });
    }
  });
}

function addLocOnGmb(curr){
  var form = $(curr).closest('form');
  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      gmb_account:{
        required:true
      },
      company_id:{
        required:true
      },
      brand_id:{
        required:true
      },
      manager_id:{
        required:true
      }
    },
    messages: {
      gmb_account:{
        required:'Please Select GMB Account'
      },
      company_id:{
        required:'Please Select Company'
      },
      brand_id:{
        required:'Please Select Brand'
      },
      manager_id:{
        required:'Please Select Manager'
      }
    },
    submitHandler: function() {
      var submitBtn = $(curr).closest('form').find('.btn');
      submitBtn.attr('disabled',true);
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Adding...');
      $(curr).closest('form').find('.add-loc-res').removeClass('text-danger');
      $(curr).closest('form').find('.add-loc-res').addClass('text-info');
      $(curr).closest('form').find('.add-loc-res').html('Updating...');
      var url = $(curr).closest('form').attr('action');
      var formData = $(curr).closest('form').serialize();
      $.ajax({
        url:url,
        method:"GET",
        data:formData,
        dataType:'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          $(curr).closest('form').find('.add-loc-res').removeClass('text-danger');
          $(curr).closest('form').find('.add-loc-res').removeClass('text-success');
          $(curr).closest('form').find('.add-loc-res').removeClass('text-info');
          $(curr).closest('form').find('.add-loc-res').addClass(data.class_name);
          $(curr).closest('form').find('.add-loc-res').html(data.message);
        }
      });
    }
  });
}

function checkvalidation(curr){
  var form = $(curr).closest('form');
  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      brand_id:{
        required:true,
      },
      // store_id:{
      //     required:true,
      // },
      gallery_type:{
        required:true,

      },
      status:{
        required:true,
      }
    },
    messages: {
      brand_id:{
        required:'Please Select Brand Name',
      },
      // store_id:{
      //     required:'Please Select Store Name',
      // },
      gallery_type:{
        required:'Please Select Gallery Type',
      },
      status:{
        required:'Please Select Status',  
      }
    },
    submitHandler: function() {
      // $(curr).html('<i class="fa fa-spinner fa-spin"></i>Loading...');
      var formData = new FormData($(form)[0]);
      $(form).find('.btn-success').attr('disabled',true);
      $.ajax({
        url:form.attr('action'),
        method:"POST",
        data:formData,
        dataType:'html',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          $('#mycreatemodel').modal('show');
        },
        error:function(data) {
          // alert("Something went wrong");
        }
      });
    }
  });
}

function validateBusinessDetail(curr,class_val) {
  $('.show-poper').popover('hide');
  var form = $(curr).closest('form');
  
  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      business_name:{
        required:true
      },
      store_code:{
        required:true,
        maxlength:64,
        remote: {
            url: '../validate-store-code',
            type: 'POST',
            data: {
                id: function() {
                    return $('#business_detail_form :input[name="store_id"]').val();
                },
                brand_id: function() {
                    return $('#business_detail_form :input[name="brand_id"]').val();
                },
                _token: function() {
                    return $('#business_detail_form :input[name="_token"]').val();
                }
            }
        }
      },
      website:{
        regex:/^(http:\/\/www\.|https:\/\/www\.|http:\/\/|https:\/\/)?[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,5}(:[0-9]{1,5})?(\/.*)?$/
      },
      from_the_business:{
        maxlength:750
      }
    },
    messages: {
      business_name:{
        required:'Please enter business name',
      },
      store_code:{
        required:'Please enter storecode',
        maxlength:'Maximum 64 characters are allowed',
        remote: 'This store code already assigned.'
      },
      website:{
        regex:'Please enter valid website. ex: http://www.google.com/'
      },
      from_the_business:{
        maxlength:'Maximum 750 characters are allowed'
      }
    },
    submitHandler: function() {
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Loading...');

      var formData = new FormData($(form)[0]);
      $(form).find('.btn-success').attr('disabled',true);

      $.ajax({
        url:form.attr('action'),
        method:"POST",
        data:formData,
        dataType:'html',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          var business_val = $("#set_business_name").val();

          $("#get_store_name").html(business_val);
          $(".edit_"+class_val).hide();
          $("."+class_val).show();
          $("."+class_val).html(data);
          $(".spin_"+class_val).find('.btn-default').css('display','');
          $(".spin_"+class_val).find('.btn-default').html('<i class="fas fa-edit">Edit</i>');
          $(".spin_"+class_val).removeClass('card card-primary');
          $(".spin_"+class_val).addClass('card card-success');
          $("#verify_icon_"+class_val).html('<i class="fa fa-check-circle"></i>&nbsp;&nbsp;');
          $(form).find('.btn-success').attr('disabled',false);
          $(curr).html('Save');
          $("#hidden_"+class_val).val('true');
          loadRecapcha();
        },
        error:function(data) {
          alert("Something went wrong");
          loadRecapcha();
        }
      });
    }
  });
}

function validateContactDetail(curr,class_val){
  $('.show-poper').popover('hide');
  var form = $(curr).closest('form');
  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      address:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,.&/]{5,80}$/
      },
      address1:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,.&/]{5,80}$/
      },
      address2:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,./]{5,80}$/
      },
      address3:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,./]{5,80}$/
      },
      address4:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,./]{5,80}$/
      },
      sub_locality:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,.]{5,80}$/
      },
      locality:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z]{3,80}$/
      },
      primary_phone:{
        regex: /^[0-9 +-]{5,20}$/
      },
      additional_phones:{
        regex: /^[0-9 +-,]{5,50}$/
      },
      whatsapp_number:{
        regex: /^[0-9 +]{5,20}$/
      }
    },
    messages: {
      address:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid address line 1'
      },
      address1:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid address line 2'
      },
      address2:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid address line 3'
      },
      address3:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid address line 4'
      },
      address4:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid address line 5'
      },
      sub_locality:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid sub locality'
      },
      locality:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid locality'
      },
      primary_phone:{
        regex:'Please enter valid phone number'
      },
      additional_phones:{
        regex:'Please enter valid additional phone number'
      },
      whatsapp_number:{
        regex:'Please enter valid whatsapp number'
      }
    },
    submitHandler: function() {
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Loading...');
      var formData = new FormData($(form)[0]);
      $(form).find('.btn-success').attr('disabled',true);
      $.ajax({
        url:form.attr('action'),
        method:"POST",
        data:formData,
        dataType:'html',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          $(".edit_"+class_val).hide();
          $("."+class_val).show();
          $("."+class_val).html(data);
          $(".spin_"+class_val).find('.btn-default').css('display','');
          $(".spin_"+class_val).find('.btn-default').html('<i class="fas fa-edit">Edit</i>');
          $(".spin_"+class_val).removeClass('card card-primary');
          $(".spin_"+class_val).addClass('card card-success');
          $("#verify_icon_"+class_val).html('<i class="fa fa-check-circle"></i>&nbsp;&nbsp;');
          $(form).find('.btn-success').attr('disabled',false);
          $(curr).html('Save');
          $("#hidden_"+class_val).val('true');
          loadRecapcha();
        },
        error:function(data) {
          alert("Something went wrong");
          loadRecapcha();
        }
      });
    }
  });
}

function isurlpresent() {
  return $('#validateforlabel').val().length > 0;
}

function islabelpresent() {
  return $('#validateforurl').val().length > 0;
}

function validateAmenities(curr,class_val){
    $('.show-poper').popover('hide');
    var form = $(curr).closest('form');
    $(form).validate({
        errorPlacement: function errorPlacement(error, element) { element.after(error); },
        errorClass: 'font-12 text text-danger',
        errorElement : 'span',
        submitHandler: function() {
            $(curr).html('<i class="fa fa-spinner fa-spin"></i>Loading...');
            var formData = new FormData($(form)[0]);
            $(form).find('.btn-success').attr('disabled',true);
            $.ajax({
              url:form.attr('action'),
              method:"POST",
              data:formData,
              dataType:'html',
              contentType: false,
              cache: false,
              processData: false,
              success:function(data)
              {
                $(".edit_"+class_val).hide();
                $("."+class_val).show();
                $("."+class_val).html(data);
                $(".spin_"+class_val).find('.btn-default').css('display','');
                $(".spin_"+class_val).find('.btn-default').html('<i class="fas fa-edit">Edit</i>');
                $(".spin_"+class_val).removeClass('card card-primary');
                $(".spin_"+class_val).addClass('card card-success');
                $("#verify_icon_"+class_val).html('<i class="fa fa-check-circle"></i>&nbsp;&nbsp;');
                $(form).find('.btn-success').attr('disabled',false);
                $(curr).html('Save');
                $("#hidden_"+class_val).val('true');
                loadRecapcha();
              },
              error:function(data)
              {
                alert("Something went wrong");
                loadRecapcha();
              }
            });
        }
        
    });
}

function validateOthers(curr,class_val){
  $('.show-poper').popover('hide');
  var form = $(curr).closest('form');
  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      "label_other_websites[]":{
        required:isurlpresent,
      },
      "url_other_websites[]":{
        required:islabelpresent,
        regex:/^(http:\/\/www\.|https:\/\/www\.|http:\/\/|https:\/\/)?[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,5}(:[0-9]{1,5})?(\/.*)?$/
      },
      labels:{
        maxlength:50
      }
    },
    messages: {
      "label_other_websites[]":{
        required:"Please enter label of website",
      },
      "url_other_websites[]":{
        required:'Please enter website url with label',
        regex:'Please enter valid website. ex: http://www.google.com/'
      },
      labels:{
        maxlength:'Maximum 50 characters are allowed'
      }
    },
    submitHandler: function() {
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Loading...');
      var formData = new FormData($(form)[0]);
      $(form).find('.btn-success').attr('disabled',true);
      $.ajax({
        url:form.attr('action'),
        method:"POST",
        data:formData,
        dataType:'html',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          $(".edit_"+class_val).hide();
          $("."+class_val).show();
          $("."+class_val).html(data);
          $(".spin_"+class_val).find('.btn-default').css('display','');
          $(".spin_"+class_val).find('.btn-default').html('<i class="fas fa-edit">Edit</i>');
          $(".spin_"+class_val).removeClass('card card-primary');
          $(".spin_"+class_val).addClass('card card-success');
          $("#verify_icon_"+class_val).html('<i class="fa fa-check-circle"></i>&nbsp;&nbsp;');
          $(form).find('.btn-success').attr('disabled',false);
          $(curr).html('Save');
          $("#hidden_"+class_val).val('true');
          loadRecapcha();
        },
        error:function(data) {
          alert("Something went wrong");
          loadRecapcha();
        }
      });
    }
  });
}

function selectImg(curr){
  var _URL = window.URL || window.webkitURL;
  var Extension = '';
  var error = '';
  var file, img;
  var size;

  if (window.ActiveXObject) {
    var fso = new ActiveXObject("Scripting.FileSystemObject");
    var filepath = curr.value;
    var thefile = fso.getFile(filepath);
    var sizeinbytes = thefile.size;
  }
  else {
    var filepath = curr.value;
    var Extension = filepath.substring(filepath.lastIndexOf('.') + 1).toLowerCase();
    var sizeinbytes = curr.files[0].size;
  }

  if (Extension == "webp" || Extension == "png" || Extension == "jpeg" || Extension == "jpg" || Extension == "ico") {
    if (sizeinbytes > 1000000) {
      alert('Image size should be less than 1MB.');
      curr.value = '';
      return false;
    }
  }
  else {
    alert(' Uploaded file is not a valid image. Only JPEG, JPG, ICO and PNG files are allowed.');
    curr.value = '';
    return false;
  }

  if ((file = curr.files[0])) {
    img = new Image();
    img.onload = function() {
      if($(curr).attr('name')=='m_fav_icon' && (this.width > 32 || this.height > 32)){
        alert('Fav Icon height and width should be less than 32px.');
        curr.value = '';
        error = 'error';
        return false;
      }
    };

    img.onerror = function() {
      alert( "not a valid file: " + file.type);
    };

    img.src = _URL.createObjectURL(file);
  }

  var readURL = function(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();

      reader.onload = function (e) {
        if(error != 'error'){
          $(curr).closest('.form-group').find('.avatar').attr('src', e.target.result);
          $(curr).closest('.form-group').find('.avatar').css('display', 'block');
        }
      }

      reader.readAsDataURL(input.files[0]);
    }
  };

  $(curr).on('change', function(){
    readURL(this);
  });
}

$('#commondataform').validate({
  errorPlacement: function errorPlacement(error, element) { 
    if (element.attr("aria-hidden") == "true") {
      element.parent().after(error);
    }
    else {
      error.insertAfter(element);
    }
  },
  errorClass: 'font-12 text text-danger',
  errorElement : 'span'
});

function validateBanners(curr){
  var form = $(curr).closest('form');
  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      brand_id:{
        required:true,
      },
      page:{
        required:true,
      },
      gallery_type:{
        required:true,
      },
      status:{
        required:true,
      }
    },
    messages: {
      brand_id:{
        required:'Please Select Brand Name',
      },
      store_id:{
        required:'Please Select Page For Banner',
      },
      gallery_type:{
        required:'Please Select Gallery Type',
      },
      status:{
        required:'Please Select Status',  
      }
    },
    submitHandler: function() {
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Next');
      var formData = new FormData($(form)[0]);
      $(form).find('.btn-success').attr('disabled',true);
      $.ajax({
        url:form.attr('action'),
        method:"POST",
        data:formData,
        dataType:'html',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
           $('#mycreatemodel').modal('show');
        },
        error:function(data) {
          // alert("Something went wrong");
        }
      });
    }
  });
}

$(document).ready(function () {
  $('#reported-url-form').validate({
    errorPlacement: function errorPlacement(error, element) { 
      if (element.attr("aria-hidden") == "true") {
        element.parent().after(error);
      }
      else {
        error.insertAfter(element);
      }
    },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      "brand_id":{
        required:true
      },
      "report_url":{
        required:true,
        url: true
      }
    },
    messages: {
      "brand_id":{
        required:"Please Select Brand"
      },
      "report_url":{
        required:"Please Enter URL for report",
        url: "Please enter valid URL"
      }
    },
    submitHandler: function(form) {
      $(form).find('.btn-outline-primary').html('<i class="fa fa-spinner fa-spin"></i>Loading');
      $(form).find('.btn-outline-primary').attr('disabled',true);
      $.ajax({
        url:$('#reported-url-form').attr('action'),
        type:"POST",
        data:$('#reported-url-form').serialize(),
        dataType:'JSON',
        success:function(data) {
          $('#message').removeClass('d-none');
          $('#message').removeClass('alert-danger');
          $('#message').removeClass('alert-success');
          $('#message').html(data.message);
          $('#message').addClass(data.class_name);
          if(data.type === 'success') {
            window.location.replace(data.url);
          }
          else {
            $('#reported-url-form').find('.btn-outline-primary').removeAttr('disabled');
            $('#reported-url-form').find('.btn-outline-primary').html('Save URL');
          }
        },
        error:function(data) {
          alert("Something went wrong");
        }
      });
    }
  });
});

//  TO VALIDATE STORE DETAILS FORM "STORE DETAIL" SECTION
function validateTempBusinessDetail(curr,class_val) {
  $('.show-poper').popover('hide');
  var form = $(curr).closest('form');
  
  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      business_name:{
        required:true
      },
      store_code:{
        required:true,
        maxlength:64,
        remote: {
            url: '../validate-store-code',
            type: 'POST',
            data: {
                id: function() {
                    return $('#business_detail_form :input[name="store_id"]').val();
                },
                brand_id: function() {
                    return $('#business_detail_form :input[name="brand_id"]').val();
                },
                _token: function() {
                    return $('#business_detail_form :input[name="_token"]').val();
                }
            }
        }
      },
      website:{
        regex:/^(http:\/\/www\.|https:\/\/www\.|http:\/\/|https:\/\/)?[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,5}(:[0-9]{1,5})?(\/.*)?$/
      },
      from_the_business:{
        maxlength:750
      }
    },
    messages: {
      business_name:{
        required:'Please enter business name',
      },
      store_code:{
        required:'Please enter storecode',
        maxlength:'Maximum 64 characters are allowed',
        remote: 'This store code already assigned.'
      },
      website:{
        regex:'Please enter valid website. ex: http://www.google.com/'
      },
      from_the_business:{
        maxlength:'Maximum 750 characters are allowed'
      }
    },
    submitHandler: function() {
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Loading...');

      var formData = new FormData($(form)[0]);
      $(form).find('.btn-success').attr('disabled',true);

      $.ajax({
        url:form.attr('action'),
        method:"POST",
        data:formData,
        dataType:'html',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          loadStoreDetail(true);

          $("#hidden_"+class_val).val('true');
        },
        error:function(data) {
          alert("Something went wrong");
        }
      });
    }
  });
}

//  TO VALIDATE STORE DETAILS FORM "AMENITIES" SECTION
function validateTempAmenities(curr,class_val){
  $('.show-poper').popover('hide');
  var form = $(curr).closest('form');

  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    submitHandler: function() {
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Loading...');

      var formData = new FormData($(form)[0]);
      $(form).find('.btn-success').attr('disabled',true);

      $.ajax({
        url:form.attr('action'),
        method:"POST",
        data:formData,
        dataType:'html',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          loadAmenities(true);
          
          $(document).find("#hidden_"+class_val).val('true');
        },
        error:function(data) {
          alert("Something went wrong");
        }
      });
    }
  });
}

function saveTempPublicView(curr,class_val){
  if(class_val === 'images') {
      if(($('#files_store_manager_photo').val().trim() === "" && $('#files_store_manager_photo_hid').val().trim() === "") && ($('#files_store_locality_photo').val().trim() === "" && $('#files_store_locality_photo_hid').val().trim() === "") && ($('#files_store_front_photo').val().trim() === "" && $('#files_store_front_photo_hid').val().trim() === "")){
          $('#store_manager_photo_error').html('Please select image');
          $('#store_locality_photo_error').html('Please select image');
          $('#store_front_photo_error').html('Please select image');
          return false;
      } else {
          $('#store_manager_photo_error').html('');
          $('#store_locality_photo_error').html('');
          $('#store_front_photo_error').html('');
      }
      
      if(($('#files_store_locality_photo').val().trim() === "" && $('#files_store_locality_photo_hid').val().trim() === "") && ($('#files_store_front_photo').val().trim() === "" && $('#files_store_front_photo_hid').val().trim() === "")){
          $('#store_locality_photo_error').html('Please select image');
          $('#store_front_photo_error').html('Please select image');
          return false;
      } else {
          $('#store_locality_photo_error').html('');
          $('#store_front_photo_error').html('');
      }
      
      if($('#files_store_manager_photo').val().trim() === "" && $('#files_store_manager_photo_hid').val().trim() === ""){
          $('#store_manager_photo_error').html('Please select image');
          return false;
      } else {
          $('#store_manager_photo_error').html('');
      }
      if($('#files_store_locality_photo').val().trim() === "" && $('#files_store_locality_photo_hid').val().trim() === ""){
          $('#store_locality_photo_error').html('Please select image');
          return false;
      } else {
          $('#store_locality_photo_error').html('');
      }
      if($('#files_store_front_photo').val().trim() === "" && $('#files_store_front_photo_hid').val().trim() === ""){
          $('#store_front_photo_error').html('Please select image');
          return false;
      } else {
          $('#store_front_photo_error').html('');
      }
  } else if(class_val === 'map') {
      if($('#confirm_at_business_location').prop('checked') !== true) {
          $('#confirm_at_business_location_error').html('Please confirm that you are present inside the Business Location. ');
          return false;
      } else {
          $('#confirm_at_business_location_error').html('');
      }
  }  
  var form = $(curr).closest('form');
  $(curr).html('<i class="fa fa-spinner fa-spin"></i>Loading...');
  
  var formData = new FormData($(form)[0]);
  $(form).find('.btn-success').attr('disabled',true);
  
  $.ajax({
    url:form.attr('action'),
    method:"POST",
    data:formData,
    dataType:'html',
    contentType: false,
    cache: false,
    processData: false,
    success:function(data) {
      switch(class_val) {
        case 'payments': loadPayment(true); break;
        case 'map': loadMapDetail(true); break;
        case 'business_hr': loadBusinessHours(true); break;
        case 'images': loadImage(true); break;
      }
      
      $(document).find("#hidden_"+class_val).val('true');

      if(class_val == "map") {
        var checkedVal = $('input[name="checkmap"]:checked').val();
        
        if(checkedVal == "updatedLatLong"){
          var latval = $("form input[name=upd_latitude_hidden]").val();
          var longval = $("form input[name=upd_longitude_hidden]").val();
          
          $('.latjsclass').val(latval);
          $('.longjsclass').val(longval);
          $('.updlatjsclass').val(latval);
          $('.updlongjsclass').val(longval);     
        }
        else if(checkedVal == "currentLatLong"){
          var latval = $("form input[name=curr_latitude]").val();
          var longval = $("form input[name=curr_longitude]").val();
          
          $('.latjsclass').val(latval);
          $('.longjsclass').val(longval);
          $('.updlatjsclass').val(latval);
          $('.updlongjsclass').val(longval);
        }
        
        document.getElementById("defaultLatLong_input").checked = true;
        
        $("#bg_default_lat_long").addClass('bg-success');
        $("#bg_curr_lat_long").removeClass('bg-success');
        $("#bg_update_lat_long").removeClass('bg-success');
      }
    },
    error:function(data) {
      alert("Something went wrong");
    }
  });
}

function validateTempContactDetail(curr,class_val){
  $('.show-poper').popover('hide');
  var form = $(curr).closest('form');

  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      address:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,.&/]{5,80}$/
      },
      address1:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,.&/]{5,80}$/
      },
      address2:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,./]{5,80}$/
      },
      address3:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,./]{5,80}$/
      },
      address4:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,./]{5,80}$/
      },
      sub_locality:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z-,.]{5,80}$/
      },
      locality:{
        maxlength:80,
        regex: /^[0-9 a-z A-Z]{3,80}$/
      },
      primary_phone:{
        regex: /^[0-9 +]{5,20}$/
      },
      additional_phones:{
        regex: /^[0-9 +,]{5,50}$/
      },
      whatsapp_number:{
        regex: /^[0-9 +]{5,20}$/
      }
    },
    messages: {
      address:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid address line 1'
      },
      address1:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid address line 2'
      },
      address2:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid address line 3'
      },
      address3:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid address line 4'
      },
      address4:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid address line 5'
      },
      sub_locality:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid sub locality'
      },
      locality:{
        maxlength:'Maximum 80 characters are allowed',
        regex:'Please enter valid locality'
      },
      primary_phone:{
        regex:'Please enter valid phone number'
      },
      additional_phones:{
        regex:'Please enter valid additional phone number'
      },
      whatsapp_number:{
        regex:'Please enter valid whatsapp number'
      }
    },
    submitHandler: function() {
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Loading...');

      var formData = new FormData($(form)[0]);
      $(form).find('.btn-success').attr('disabled',true);

      $.ajax({
        url:form.attr('action'),
        method:"POST",
        data:formData,
        dataType:'html',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          loadContactDetail(true);
          
          $(document).find("#hidden_"+class_val).val('true');
        },
        error:function(data) {
          alert("Something went wrong");
        }
      });
    }
  });
}

function validateTempOthers(curr,class_val){
  $('.show-poper').popover('hide');
  var form = $(curr).closest('form');

  $(form).validate({
    errorPlacement: function errorPlacement(error, element) { element.after(error); },
    errorClass: 'font-12 text text-danger',
    errorElement : 'span',
    rules: {
      "label_other_websites[]":{
        required:isurlpresent,
      },
      "url_other_websites[]":{
        required:islabelpresent,
        regex:/^(http:\/\/www\.|https:\/\/www\.|http:\/\/|https:\/\/)?[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,5}(:[0-9]{1,5})?(\/.*)?$/
      },
      labels:{
        maxlength:50
      }
    },
    messages: {
      "label_other_websites[]":{
        required:"Please enter label of website",
      },
      "url_other_websites[]":{
        required:'Please enter website url with label',
        regex:'Please enter valid website. ex: http://www.google.com/'
      },
      labels:{
        maxlength:'Maximum 50 characters are allowed'
      }
    },
    submitHandler: function() {
      $(curr).html('<i class="fa fa-spinner fa-spin"></i>Loading...');

      var formData = new FormData($(form)[0]);
      $(form).find('.btn-success').attr('disabled',true);

      $.ajax({
        url:form.attr('action'),
        method:"POST",
        data:formData,
        dataType:'html',
        contentType: false,
        cache: false,
        processData: false,
        success:function(data) {
          loadOthers(true);
          
          $(document).find("#hidden_"+class_val).val('true');
        },
        error:function(data) {
          alert("Something went wrong");
        }
      });
    }
  });
}