<main>
    <div id="container"> 
        <div class="form-box">
                  <?php if(isset($_SESSION['msg'])): ?>
     <div class="message">
          <p class="success"><?= $_SESSION['msg']; ?></p>
     </div>
     <?php endif; unset($_SESSION['msg']);?>
            <ul class="ul">
                <?php foreach ($topics as $value):?>
                <li><a href="?topicNumber=<?= $value["topicNumber"] ?>" class="topicContent"><?= $value["topicName"] ?></a>
                <div class="li_di_elements">
                    <span id="like" class="likes">Likes: <?= $value["likeNumbers"] ?></span>
                    <span id="dislike" class="dislikes">Dislikes: <?= $value["dislikeNumbers"] ?></span>
                </div>
                <div class="btn_like_dislike">
                               <button type="submit" id="submitLike"><img src="assets/images/asset_images/like_button_thumbs_up_cartoon_style.jpg" id="like" alt="like" >
                </button>

                  <button type="submit" id="submitDislike">
                    <img src="assets/images/asset_images/dislike_button_thumbs_up_cartoon_style.jpg" id="dislike" alt="dislike" >
                    </button>

                        <button type="reset" id="resetLike">
                                <img src="assets/images/asset_images/undo.png" id="revert" alt="revert" >
                        </button>
                </div>
         
            
            
            </li>
                <?php endforeach; ?>
            </ul>
            <div class="paginator"> 
                <a href="#first">First</a>
                <a href="#" class="disabled">Previous</a>
                <a href="#1" class="activepage">1</a>
                <a href="#2">Next</a>
                <a href="#last">Last</a>
            </div>
        </div>
    </div>
</main>