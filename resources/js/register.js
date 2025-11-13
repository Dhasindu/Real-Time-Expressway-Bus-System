document.getElementById('userselection').addEventListener('click', function(event) {
    console.log(document.getElementById('userselection'));
// Check if a radio button was clicked
if (event.target.type === 'radio') {
    const uservalue = event.target.value;
    var userdrive= document.getElementById('drivercolume');
    var userowner= document.getElementById('ownercolume');
    var userownernic= document.getElementById('ownercolumenic');
    var userownercomp= document.getElementById('ownercompany');
    
    console.log(userownercomp);
    
    if (uservalue === 'Driver') {
        userdrive.style.display="flex";
        userowner.style.display="none";
        userownernic.style.display="none";
        userownercomp.style.display="none";
        

    
    } else if (uservalue === 'Owner') {
        userdrive.style.display="none";
        userowner.style.display="block";
        userownernic.style.display="block";
        userownercomp.style.display="block";

    }
    else{
        userdrive.style.display="none";
        userowner.style.display="none";
        userownernic.style.display="none";
        userownercomp.style.display="none";

    }  
}
});