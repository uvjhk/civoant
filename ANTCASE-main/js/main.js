let eye =  document.querySelector("#eye");
let btnPass = document.querySelector(".input__box-eye");
let inputPass = document.querySelector("#pass");
btnPass.onclick = function(){
  if (inputPass.getAttribute('type') === 'password'){
    inputPass.setAttribute('type', 'text');
    eye.src = "images/eye-open.svg";
  }else{
    inputPass.setAttribute('type', 'password');
    eye.src = "images/eye.svg";
  }
}
$(document).ready(function () {
   $("#pass").keyup(function() {
      var pass = $("#pass").val();
      $("#attention").html(check(pass));
   });
   function check(pass) {
      var protect = 0;
      //a,s,d,f
      var small = "([a-z]+)";
      if(pass.match(small)) {
        protect++;
      }
      //A,B,C,D
      var big = "([A-Z]+)";
      if(pass.match(big)) {
        protect++;
      }
      //1,2,3,4,5 ... 0
      var numb = "([0-9]+)";
      if(pass.match(numb)) {
        protect++;
      }
      //!@#$
      if(pass.match(/\W/)) {
        protect++;
      }
      if(protect <= 2) {
        return '<span class="red">Слабый пароль</span>';
      }
      if(protect > 3) {
        return '<span class="green">Надежный пароль</span>';
      }
   }
});