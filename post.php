<?php
    include_once("templates/header.php");

    if(isset($_GET['id'])) {
        $postId = $_GET['id'];
        $currentPost;

        foreach ($posts as $post) {
            if ($post['id'] == $postId) {
                $currentPost = $post;
            }
        }
    }
?>    
    <main id="post-container">
        <div class="content-container">
            <h1 id="main-title"><?= $currentPost['title'] ?></h1>
            <p id="post-description"><?= $currentPost['description'] ?></p>
            <div class="img-container">
                <img src="/img/<?= $currentPost['img'] ?>" alt="<?= $currentPost['title'] ?>">
            </div>
            <p class="post-content">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Numquam, consequatur quod similique, ipsam odit ipsa nulla itaque pariatur quasi officia impedit quo ratione quibusdam laborum quam saepe. In, ex id?
                Porro ipsum eum sit mollitia? Veniam cumque ad temporibus corporis error eius, sunt tenetur, vel quasi repellat alias optio beatae voluptates sapiente facilis molestias doloremque. Consectetur in dignissimos aut nulla!
                Est nihil delectus libero laborum aspernatur at nostrum eum perferendis sapiente ullam. Tenetur corrupti aliquid veritatis! Consectetur libero, voluptatibus deserunt perspiciatis, distinctio alias odit error suscipit, blanditiis incidunt esse earum.
                Eaque, ipsam nemo. Ex quam sequi repellat quia culpa id sunt repudiandae, suscipit minus qui beatae voluptatem minima veniam doloribus quae, debitis maxime quas? Porro debitis quis magni nobis eius.
                Asperiores accusantium, praesentium doloribus, ab dolores laboriosam nihil perspiciatis modi sit autem ipsa recusandae consequuntur. Facere ad in modi, id perferendis, quae dolores libero quia nihil nostrum labore, quos inventore?
            </p>            
            <p class="post-content">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Numquam, consequatur quod similique, ipsam odit ipsa nulla itaque pariatur quasi officia impedit quo ratione quibusdam laborum quam saepe. In, ex id?
                Porro ipsum eum sit mollitia? Veniam cumque ad temporibus corporis error eius, sunt tenetur, vel quasi repellat alias optio beatae voluptates sapiente facilis molestias doloremque. Consectetur in dignissimos aut nulla!
                Est nihil delectus libero laborum aspernatur at nostrum eum perferendis sapiente ullam. Tenetur corrupti aliquid veritatis! Consectetur libero, voluptatibus deserunt perspiciatis, distinctio alias odit error suscipit, blanditiis incidunt esse earum.
                Eaque, ipsam nemo. Ex quam sequi repellat quia culpa id sunt repudiandae, suscipit minus qui beatae voluptatem minima veniam doloribus quae, debitis maxime quas? Porro debitis quis magni nobis eius.
                Asperiores accusantium, praesentium doloribus, ab dolores laboriosam nihil perspiciatis modi sit autem ipsa recusandae consequuntur. Facere ad in modi, id perferendis, quae dolores libero quia nihil nostrum labore, quos inventore?
            </p>
        </div>
        <aside id="nav-container">
            <h3 id="tags-title">Tags</h3>
            <ul id="tag-list">
                <?php foreach($currentPost['tags'] as $tag): ?>
                    <li><a href="#"><?= $tag ?></a></li>
                <?php endforeach; ?>
            </ul>
            <h3 id="categories-title">Categorias</h3>
            <ul id="categories-list">
                <?php foreach($categories as $category): ?>
                    <li><a href="#"><?= $category ?></a></li>
                <?php endforeach; ?>
            </ul>
        </aside>
    </main>






<?php
    include_once("templates/footer.php");
?>