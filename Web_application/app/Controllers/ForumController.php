<?php

namespace App\Controllers;

use App\Helpers\Validation;
use App\Models\ProfileLogger;
use App\Models\Topic;
use Core\Auth;
use Core\Controller;

class ForumController extends Controller
{
    public function home()
    {
        Auth::requireLogin();
        if (!isset($_GET["pag"])) header('Location: index.php?page=forum/forum&pag=1');
        $limit = 5;
        $page = isset($_GET["pag"]) ? $_GET["pag"] : 0;
        $totalRow = Topic::countRowsForTopics();
        $topicList = Topic::printTopics($limit, $page);
        $totalPages = ceil(($totalRow / $limit));
        $paginationStart = max(1, $page - floor($limit / 2));
        $paginationEnd = $paginationStart + $limit - 1;

        if ($paginationEnd > $totalPages) {
            $paginationEnd = $totalPages;
            $paginationStart = max(1, $paginationEnd - $limit + 1);
        }

        $this->view('forum/forum', [
            "topics" => $topicList,
            "total_pages" => $totalPages,
            "page" => $page,
            "pagStart" => $paginationStart,
            "pagEnd" => $paginationEnd
        ]);
    }
    public function add_topic()
    {
        Auth::requireLogin();
        $this->view('forum/add_topic');
    }
    public function insert_topic()
    {
        Auth::requireLogin();
        $data = $_POST;
        /*
        print_r($data);
        foreach ($data as $key => $value) {
            echo $key.":".$value."<br>";
        }
        */
        $errors = [];
        $errors = Validation::validateForumInput($data);

        if ((int)count($errors) === 0) {

            ProfileLogger::log($_SESSION['user']['id'], "Successfully added new topic.");
            Topic::insertTopic($data);
            $_SESSION['msg'] = "Successfully added new topic.";

            header("Location: index.php?page=forum/forum");
        }

        $this->view("forum/add_topic", [
            "errors" => $errors
        ]);
    }
}
