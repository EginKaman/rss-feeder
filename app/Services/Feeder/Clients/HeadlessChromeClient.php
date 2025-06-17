<?php

declare(strict_types=1);

namespace App\Services\Feeder\Clients;

use App\Services\Feeder\Contracts\Client as ClientContract;
use App\Services\Feeder\Data\NetworkResponse;
use App\Services\Feeder\Exceptions\ResponseException;
use App\Services\Feeder\Exceptions\ResponseValueException;
use HeadlessChromium\Browser\ProcessAwareBrowser;
use HeadlessChromium\BrowserFactory;
use HeadlessChromium\Cookies\CookiesCollection;
use HeadlessChromium\Exception\CommunicationException;
use HeadlessChromium\Exception\EvaluationFailed;
use HeadlessChromium\Exception\JavascriptException;
use HeadlessChromium\Exception\NavigationExpired;
use HeadlessChromium\Exception\NoResponseAvailable;
use HeadlessChromium\Exception\OperationTimedOut;
use HeadlessChromium\Page;

class HeadlessChromeClient implements ClientContract
{
    protected BrowserFactory $browserFactory;
    protected ProcessAwareBrowser $browser;

    protected Page $page;
    protected array $networkResponses;

    public function __construct()
    {
        $this->browserFactory = new BrowserFactory('google-chrome');
        $this->browserFactory->setOptions(config('feeder.clients')[__CLASS__]);
    }

    public function setReferer(string $referer): self
    {
        $this->browserFactory->addOptions([
            'headers' => [
                'Referer' => $referer,
            ],
        ]);

        return $this;
    }

    public function setCookies(array $cookies): self
    {
        $cookieCollection = new CookiesCollection($cookies);

        $this->page->setCookies($cookieCollection);

        return $this;
    }

    public function withProxy(): self
    {
        $this->browserFactory->addOptions([
            'proxy' => config('feeder.proxy'),
        ]);

        return $this;
    }

    /**
     * @throws ResponseException
     */
    public function get(string $url): self
    {
        try {
            $this->init();

            $this->page->navigate($url)
                ->waitForNavigation();
        } catch (OperationTimedOut|NoResponseAvailable|NavigationExpired|CommunicationException $e) {
            throw new ResponseException($e->getMessage(), $e->getCode(), $e);
        }

        return $this;
    }

    /**
     * @throws ResponseValueException
     */
    public function getBody(): string
    {
        try {
            return "<!DOCTYPE html>\n".html_entity_decode($this->page->getHtml());
        } catch (CommunicationException|EvaluationFailed|JavascriptException $e) {
            throw new ResponseValueException($e->getMessage(), $e->getCode(), $e);
        }
    }

    public function getContentType(): string
    {
        try {
            return $this->page->evaluate('document.contentType')->getReturnValue();
        } catch (CommunicationException|EvaluationFailed|JavascriptException $e) {
            throw new ResponseValueException($e->getMessage(), $e->getCode(), $e);
        }
    }

    public function getStatus(): int
    {
        try {
            $currentUrl = $this->page->getCurrentUrl();

            return $this->networkResponses[$currentUrl]->status;
        } catch (CommunicationException $e) {
            throw new ResponseValueException($e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * @throws OperationTimedOut
     * @throws CommunicationException
     * @throws NoResponseAvailable
     */
    protected function init(): void
    {
        $this->browser = $this->browserFactory->createBrowser();

        $this->page = $this->browser->createPage();

        $this->page->getSession()->on(
            'method:Network.responseReceived',
            function (array $params): void {
                if ($params['type'] === 'Document') {
                    $this->networkResponses[$params['response']['url']] = new NetworkResponse(
                        $params['response']['url'],
                        $params['response']['status'],
                        $params['response']['mimeType']
                    );
                }
            }
        );
    }
}
