document.getElementById("admissionForm").addEventListener("submit", function(e){
  e.preventDefault();
  alert("✅ Your admission form has been submitted successfully! Our team will contact you soon.");
  this.reset();
});
