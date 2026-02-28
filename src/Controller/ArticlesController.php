<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
   use App\Entity\Article;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ArticleRepository;

final class ArticlesController extends AbstractController
{
 

// ... dans la classe ArticlesController



#[Route('/articles', name: 'app_articles')]
public function index(ArticleRepository $articleRepository): Response
{
    $articles = $articleRepository->findAll();

    return $this->render('articles/index.html.twig', [
        'articles' => $articles,
    ]);
}



#[Route('/articles/{id}', name: 'app_article_detail', requirements: ['id' => '\d+'])]
public function detail(Article $article): Response
{
    return $this->render('articles/detail.html.twig', [
        'article' => $article,
    ]);
}
}
