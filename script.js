$(document).ready(function () {
    getdata(); // Page load-ல் data load ஆகும்

    $('.addblogsubmit').on('click', function () {
        var title = $('.title').val();
        var blogcontent = $('.blogcontent').val();
        var content = blogEditor.getData(); // CKEditor instance

        var imageFile = $('.img')[0].files[0]; // Image input field-ல் இருந்து file வாங்குறது

        let formData = new FormData();
        formData.append('title', title);
        formData.append('blogcontent', blogcontent);
        formData.append('content', content);
        formData.append('blogimg', imageFile); // Image name="blogimg" என்பதை php file-ல் handle செய்ய வேண்டும்

        $.ajax({
            url: 'config/post.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log('Server Response:', response);
                $('.error-msg').html('<div class="alert alert-success">Blog added successfully!</div>');
                $('#addblog').modal('hide');
                $('#addblogfrm')[0].reset(); // form clear
                blogEditor.setData(''); // CKEditor clear
                getdata(); // refresh blog list
            }
        });
    });





    function getdata() {
        $.ajax({
            url: 'config/fetch.php',
            method: 'GET',
            dataType: 'json', // Ensure response is parsed as JSON
            success: function (response) {
              
                $('#tbody').html(""); 
    
                $.each(response, function (key, val) {
         
                    
                    $('#tbody').append(
                        '<tr>' +
                            '<td class="blog-id">' + val['ID'] + '</td>' +
'<td style="width: 40%;"><img src="uploadsblogs/' + val['blogimg'] + '" width="100" alt="Blog Image"></td>'+
                                  '<td style="width: 40%;">' + val['title'] + '</td>' +
                                        '<td style="width: 40%;">' + val['blogcontent'] + '</td>' +
                            '<td style="width: 40%;">' + val['content'] + '</td>' +
                               '<td>' + val['created_at'] + '</td>' +
                            '<td>' +
                                '<button class="btn btn-danger btn-sm blogdeletebtn">Delete</button>' +
                            '</td>' +
                        '</tr>'
                    );
                });
            },
            
        });
    }


 

 $(".confirm-delete").click(function(){

        var delete_id = $('#deleblogid').val();

        $.ajax({
            type:"post",
            url:'config/post.php',
            data:{
               'checking_delete':true,
                'delete_id':delete_id
            },
            datatype:"json",
            success:function(data){
            
               $('.msg').append('<div class="alert alert-success alert-dismissible fade show" role="alert">\
            <strong>'+data+'</strong> \
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>\
          </div>')
          getdata();
          $('#deleteModal').modal('hide');
               
            }
        })
    })


  $(document).on('click','.blogdeletebtn', function(){
    

        var delete_id = $(this).closest('tr').find('.blog-id').text();
      
          $('#deleblogid').val(delete_id)
         $('#deleteModal').modal('show');

  })



    $('#showPassword').change(function () {

      let passwordfield = $('#password');
  
      if ($(this).is(":checked")) {
  
        passwordfield.attr('type', 'text');
      }
      else {
  
        passwordfield.attr('type', 'password');
      }
    })


  
  })
    