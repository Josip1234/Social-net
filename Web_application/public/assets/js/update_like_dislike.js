function updateLike(id){
    //submitLike button id for submit likes
    //like
    let likeValue=document.getElementById('like'+id);
    let value=likeValue.innerText;
    let numbers = value.replace(/\D/g, '');
    numbers++;
    likeValue.innerText="Likes: "+numbers;
}
function updateDislike(id){
    //submitDislike button id for submitting dislike
    //dislike
    let dislikeValue=document.getElementById('dislike'+id);
    let value=dislikeValue.innerText;
    let numbers = value.replace(/\D/g, '');
    numbers++;
    dislikeValue.innerText="Dislikes: "+numbers;
}
function resetLike(id, originalValue){
    //resetLike button id for reset like reset values on state before user has been updated value for like
    //like
    let likeValue=document.getElementById('like'+id);
    likeValue.innerText="Likes: "+originalValue;

}
function resetDislike(id, originalValue){
    //resetDislike button id for reset dislike reset values on state before user has been updated value for dislike
    //dislike
      let dislikeValue=document.getElementById('dislike'+id);
    dislikeValue.innerText="Dislikes: "+originalValue;
}