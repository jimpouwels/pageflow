<?php

namespace Pageflow\Core\frontend;

use Pageflow\Core\database\dao\ImageDao;
use Pageflow\Core\database\dao\ImageDaoMysql;
use Pageflow\Core\elements\article_overview_element\ArticleOverviewElement;
use Pageflow\Core\frontend\helper\FrontendHelper;
use Pageflow\Core\modules\articles\model\Article;
use Pageflow\Core\modules\articles\service\ArticleInteractor;
use Pageflow\Core\modules\articles\service\ArticleService;
use Pageflow\Core\modules\blocks\model\Block;
use Pageflow\Core\modules\images\model\Image;
use Pageflow\Core\modules\pages\model\Page;
use Pageflow\Core\utilities\DateUtility;

class ArticleOverviewElementFrontendVisual extends ElementFrontendVisual {

    private ImageDao $imageDao;
    private ArticleService $articleService;

    public function __construct(Page $page, ?Article $article, ?Block $block, ArticleOverviewElement $articleOverviewElement) {
        parent::__construct($page, $article, $block, $articleOverviewElement);
        $this->imageDao = ImageDaoMysql::getInstance();
        $this->articleService = ArticleInteractor::getInstance();
    }

    public function loadElement(array &$data): void {
        $data["title"] = $this->toHtml($this->getElement()->getTitle());
        $data["articles"] = $this->getArticles();
        $data["terms"] = $this->getTermsData();
    }

    private function getTermsData(): array {
        $termsData = array();
        foreach ($this->getElement()->getTerms() as $term) {
            $termsData[] = $term->getName();
        }
        return $termsData;
    }

    private function getArticles(): array {
        $exclude = null;
        if (!$this->getElement()->includeCurrentArticle()) {
            $exclude = $this->getArticle()?->getId();
        }
        $publishedOnly = true;
        if (FrontendHelper::isPreviewMode()) {
            $publishedOnly = false;
        }
        $articles = $this->getElement()->getArticles($exclude, $this->getArticle()?->getParentArticleId(), $publishedOnly);
        $articlesData = array();
        foreach ($articles as $article) {
            $articleData = array();
            $articleData["id"] = $article->getId();
            $articleData["title"] = $article->getTitle();
            $articleData["seo_title"] = $article->getSeoTitle();
            $articleData["url"] = $this->getLinkHelper()->createArticleUrl($article);
            $articleData["description"] = $this->toHtml($article->getDescription());
            $articleData["publication_date"] = DateUtility::mysqlDateToString($article->getPublicationDate(), '-');
            $articleData["sort_date_in_past"] = strtotime($article->getSortDate()) < strtotime(date('Y-m-d H:i:s', strtotime('00:00:00')));
            $articleData["sort_date"] = DateUtility::mysqlDateToString($article->getSortDate(), '-');
            $articleData["image"] = $this->getImageData($this->imageDao->getImage($article->getImageId()));
            $articleData["wallpaper"] = $this->getImageData($this->imageDao->getImage($article->getWallpaperId()));

            $terms = $this->articleService->getTermsForArticle($article);
            $termsData = array();
            foreach ($terms as $term) {
                $termsData[] = $term->getName();
            }
            $articleData["terms"] = $termsData;

            $articlesData[] = $articleData;
        }
        return $articlesData;
    }

    private function getImageData(?Image $image): ?array {
        if (!$image) {
            return null;
        }
        $imageData = array();
        $imageData["title"] = $image->getTitle();
        $imageData["alt_text"] = $image->getAltText();
        $imageData["location"] = $image->getLocation();
        $imageData["url"] = $this->getLinkHelper()->createImageUrl($image);
        $imageData["url_mobile"] = $this->getLinkHelper()->createMobileImageUrl($image);
        return $imageData;
    }

}