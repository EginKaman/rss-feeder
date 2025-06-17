<?php

declare(strict_types=1);

namespace App\Services\Feeder;

use App\Services\Feeder\Contracts\Discover as DiscoverContract;
use Dom\Element;

use const Dom\HTML_NO_DEFAULT_NS;

use Dom\HTMLDocument;
use Exception;
use Illuminate\Support\Collection;

class Discover implements DiscoverContract
{
    protected string $feedSelector = 'link[rel="alternate"]:is([type="application/rss+xml"],[type="application/atom+xml"])';
    protected string $iconSelector = 'link:is([rel="icon"],[rel="apple-touch-icon"])';
    protected HTMLDocument $htmlDocument;

    public function __construct(protected string $body)
    {
        $this->htmlDocument = HTMLDocument::createFromString($this->body, HTML_NO_DEFAULT_NS|LIBXML_NOERROR);
    }

    public function discover(string $url): self
    {
        return $this;
    }

    public function urls(): Collection
    {
        try {
            $nodes = $this->htmlDocument->querySelectorAll($this->feedSelector);

            return collect(iterator_to_array($nodes))->map(function (Element $element): Data\Discover {
                $href = $element->getAttribute('href');

                return new Data\Discover(
                    $element->getAttribute('title'),
                    $this->getIconUrl(),
                    $element->getAttribute('type'),
                    $href,
                );
            });
        } catch (Exception) {
            return new Collection();
        }
    }

    public function getTitle(): string
    {
        return $this->htmlDocument->querySelector('title')->textContent;
    }

    public function getIconUrl(): string
    {
        $nodes = $this->htmlDocument->querySelectorAll($this->iconSelector);

        return $nodes->item(0)?->getAttribute('href');
    }
}
