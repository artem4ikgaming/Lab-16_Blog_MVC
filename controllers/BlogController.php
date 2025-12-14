<?php
require_once 'models/Post.php';

class BlogController
{
    public function showAllPosts()
    {
        // CREATE
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'create') {
            Post::create(trim($_POST['title']), trim($_POST['content']));
            header('Location: index.php');
            exit;
        }

        // DELETE
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete') {
            Post::delete((int)$_POST['id']);
            header('Location: index.php');
            exit;
        }

        // UPDATE
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update') {
            Post::update(
                (int)$_POST['id'],
                trim($_POST['title']),
                trim($_POST['content'])
            );
            header('Location: index.php');
            exit;
        }

        // EDIT VIEW
        if (isset($_GET['action']) && $_GET['action'] === 'edit') {
            $post = Post::find((int)$_GET['id']);
            include 'views/editView.php';
            return;
        }

        // LIST
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';

        if ($search !== '') {
            $posts = Post::search($search);
        } else {
            $posts = Post::getAll();
        }

        $perPage = 3;
        $totalPages = max(1, ceil(count($posts) / $perPage));

        $page = isset($_GET['page'])
            ? max(1, min((int)$_GET['page'], $totalPages))
            : 1;

        $offset = ($page - 1) * $perPage;
        $posts = array_slice($posts, $offset, $perPage);

        include 'views/postsView.php';

    }

}
