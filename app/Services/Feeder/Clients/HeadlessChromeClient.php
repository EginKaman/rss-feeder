<?php

declare(strict_types=1);

namespace App\Services\Feeder\Clients;

use App\Services\Feeder\Contracts\Client as ClientContract;
use App\Services\Feeder\Contracts\Config;
use App\Services\Feeder\Data\HeadlessChromeClientConfig;
use App\Services\Feeder\Data\NetworkResponse;
use App\Services\Feeder\Exceptions\ClientCreateException;
use App\Services\Feeder\Exceptions\ClientParameterException;
use App\Services\Feeder\Exceptions\ResponseException;
use App\Services\Feeder\Exceptions\ResponseValueException;
use HeadlessChromium\Browser;
use HeadlessChromium\BrowserFactory;
use HeadlessChromium\Communication\Session;
use HeadlessChromium\Cookies\CookiesCollection;
use HeadlessChromium\Exception\BrowserConnectionFailed;
use HeadlessChromium\Exception\CommunicationException;
use HeadlessChromium\Exception\EvaluationFailed;
use HeadlessChromium\Exception\JavascriptException;
use HeadlessChromium\Exception\NavigationExpired;
use HeadlessChromium\Exception\NoResponseAvailable;
use HeadlessChromium\Exception\OperationTimedOut;
use HeadlessChromium\Page;

class HeadlessChromeClient implements ClientContract
{
    protected Page $page;
    protected array $networkResponses;
    protected Session $session;
    protected Browser $browser;

    /**
     * @param HeadlessChromeClientConfig $config
     * @throws ClientCreateException
     */
    public function __construct(protected readonly Config $config)
    {
        try {
            $this->browser = BrowserFactory::connectToBrowser($this->config->webSocketUri);

            $this->init();
        } catch (BrowserConnectionFailed|CommunicationException|NoResponseAvailable|OperationTimedOut $e) {
            throw new ClientCreateException($e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * @throws CommunicationException
     */
    public function __destruct()
    {
        $this->page->close();
    }

    public function setReferer(string $referer): self
    {
        try {
            $this->page->setExtraHTTPHeaders([
                'Referer' => $referer,
            ]);
        } catch (CommunicationException $e) {
            throw new ClientParameterException($e->getMessage(), $e->getCode(), $e);
        }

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
