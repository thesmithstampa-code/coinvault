(function($){
$(document).ready(function(){
 var $f=$("#coinvault-upload-form");
 if(!$f.length) return;
 var $s=$("#cv-status"), $btn=$("#cv-submit-btn");

 function stat(m,e){$s.text(m).removeClass('cv-error cv-success').addClass(e?'cv-error':'cv-success');}

 $f.on('submit',function(ev){
  ev.preventDefault();
  var obv=$("#cv-obverse")[0].files[0];
  var rev=$("#cv-reverse")[0].files[0];
  if(!obv||!rev){stat("Please upload both sides.",true);return;}
  $btn.prop('disabled',true).text('Uploading...');
  stat("Uploading...",false);

  var fd=new FormData();
  fd.append('obverse',obv);
  fd.append('reverse',rev);
  fd.append('title',$("#cv-title").val()||'');
  fd.append('country',$("#cv-country").val()||'');
  fd.append('year',$("#cv-year").val()||'');
  fd.append('denomination',$("#cv-denomination").val()||'');
  fd.append('ai_eval_requested',$("#cv-ai-eval").is(':checked')?'1':'0');

  $.ajax({
    url: CoinVaultUploader.apiBase + '/api/coins/upload-images',
    method:'POST',
    data:fd, processData:false, contentType:false,
    success:function(r){
      if(r && r.coin_id){
        stat("Uploaded. Redirecting...", false);
        var u=CoinVaultUploader.reviewUrl + '?coin_id=' + encodeURIComponent(r.coin_id);
        setTimeout(()=>window.location.href=u,1200);
      } else stat("Unexpected response.",true);
    },
    error:function(x){stat("Error uploading.",true);},
    complete:function(){$btn.prop('disabled',false).text('Upload Coin');}
  });
 });
});
})(jQuery);
