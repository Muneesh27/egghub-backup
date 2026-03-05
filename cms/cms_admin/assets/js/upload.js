function triggerClick(e) 
{
    document.querySelector('#profileImage').click();
}
function displayImage(e) 
{
    if (e.files[0]) 
    {
    var reader = new FileReader();
    reader.onload = function(e)
    {
        document.querySelector('#profileDisplay').setAttribute('src', e.target.result);
    }
    reader.readAsDataURL(e.files[0]);
    }
}

function triggerClick(e) 
{
    document.querySelector('#related_image2').click();
}
function displayImage(e) 
{
    if (e.files[0]) 
    {
    var reader = new FileReader();
    reader.onload = function(e)
    {
        document.querySelector('#related_display2').setAttribute('src', e.target.result);
    }
    reader.readAsDataURL(e.files[0]);
    }
}

function triggerClick(e) 
{
    document.querySelector('#related_image1').click();
}
function displayImage(e) 
{
    if (e.files[0]) 
    {
    var reader = new FileReader();
    reader.onload = function(e)
    {
        document.querySelector('#related_display1').setAttribute('src', e.target.result);
    }
    reader.readAsDataURL(e.files[0]);
    }
}