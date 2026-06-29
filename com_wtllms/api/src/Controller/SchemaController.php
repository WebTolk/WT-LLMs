<?php

namespace Webtolk\Component\Wtllms\Api\Controller;

defined('_JEXEC') or die;

use Webtolk\Component\Wtllms\Administrator\Service\SchemaDescriptorService;

final class SchemaController extends AbstractApiController
{
    protected $default_view = 'schema';

    public function display($cachable = false, $urlparams = []): static
    {
        $this->sendJson((new SchemaDescriptorService())->getLlmsJsonAgentSchema());

        return $this;
    }
}
