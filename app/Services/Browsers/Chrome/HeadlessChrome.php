<?php

declare(strict_types=1);

namespace App\Services\Browsers\Chrome;

use App\Services\Browsers\BrowserContract;
use Exception;
use HeadlessChromium\Browser\ProcessAwareBrowser;
use HeadlessChromium\BrowserFactory;

class HeadlessChrome implements BrowserContract
{
    protected BrowserFactory $browserFactory;
    protected ProcessAwareBrowser $browser;

    public function __construct()
    {
        $this->browserFactory = new BrowserFactory('google-chrome');
    }

    public function setOptions(array $options): self
    {
        $this->browserFactory->setOptions($options);

        return $this;
    }

    public function setProxy(string $proxy): self
    {
        $this->browserFactory->addOptions([
            'proxy' => $proxy,
        ]);

        return $this;
    }

    public function create(): self
    {
        $this->browser = $this->browserFactory->createBrowser();

        return $this;
    }

    public function getSocketUri(): string
    {
        return $this->browser->getSocketUri();
    }

    public function close(): void
    {
        try {
            $this->browser->close();
        } catch (Exception $e) {
        }
    }
}
