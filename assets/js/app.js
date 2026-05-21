function toggleMenu(){
    const nav = document.querySelector('.public-nav');
    if(nav) nav.classList.toggle('show');
}
function toggleSidebar(){
    const sidebar = document.querySelector('.sidebar');
    if(sidebar) sidebar.classList.toggle('show');
}
function confirmAction(message){
    return confirm(message || 'Apakah Anda yakin ingin melanjutkan?');
}
