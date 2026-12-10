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
                                <img src="assets/images/asset_images/undo_like.png" id="revertLike" alt="revert" >
               
                        </button>
                         <button type="reset" id="resetDislike">
                                <img src="assets/images/asset_images/undo_dislike.png" id="revertDislike" alt="revert" >
                               
                        </button>
                </div>
         
            
            
            </li>
                <?php endforeach; ?>
            </ul>
             <?php if($total_pages>0): ?>  
                <div class="paginator">
                <a href="?page=forum/forum&pag=<?= 1 ?>">First</a>
                <?php if ($page != 1): $previous = $page - 1; ?>
                    <a href="?page=forum/forum&pag=<?= $previous ?>">&laquo; Previous</a>
                <?php else: ?>
                    <a href="" class="disabled">&laquo; Previous</a>
                <?php endif; ?>

                <?php
                for ($i = $pagStart; $i <= $pagEnd; $i++):
               
                ?>
                <?php if($i==$page): ?>
                    <a href="?page=forum/forum&pag=<?= $i ?>" class="activepage"><?= $i ?></a>
                <?php else: ?>
                <a href="?page=forum/forum&pag=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
                <?php endfor; ?>


                <?php if ($page < $total_pages): $next = $page + 1; ?>

                    <a href="?page=forum/forum&pag=<?= $next ?>"> Next &raquo;</a>
                <?php else: ?>
                    <a href="" class="disabled"> Next &raquo;</a>

                <?php endif; ?>
                <a href="<?= "?page=forum/forum&pag=" . $total_pages . "" ?>"> Last</a>
            </div>
            <?php endif; ?>

        </div>
    </div>
</main>