$(document).ready(function () {
    $('.galleryimgdiv:lt(4)').show();
    $('.less').hide();
    var items = 8 ;
    var shown =  2;
    $('.more').click(function () {
        $('.less').show();
        shown = $('.galleryimgdiv:visible').length+3;
        if(shown< items) {
          $('.galleryimgdiv:lt('+shown+')').show(300);
        } else {
          $('.galleryimgdiv:lt('+items+')').show(300);
          $('.more').hide();
        }
    });
   
});