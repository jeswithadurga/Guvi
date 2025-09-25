$(document).ready(function(){
  $('#profileForm').on('submit', function(e){
    e.preventDefault();
    $.ajax({
      url: 'php/profile.php',
      type: 'POST',
      data: {
        email: localStorage.getItem('user'),
        age: $('#age').val(),
        dob: $('#dob').val(),
        contact: $('#contact').val()
      },
      success: function(response){
        $('#profileMsg').html(response);
      }
    });
  });
});