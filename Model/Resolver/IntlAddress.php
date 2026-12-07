<?php

namespace PostcodeEu\AddressValidationGraphQl\Model\Resolver;

use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\Webapi\Rest\Request as HttpRequest;
use PostcodeEu\AddressValidationGraphQl\Exception\GraphQlHeaderException;
use PostcodeEu\AddressValidation\Helper\ApiClientHelper;

abstract class IntlAddress implements ResolverInterface
{
    /**
     * @var ApiClientHelper
     */
    protected $_apiClientHelper;

    /**
     * @var HttpRequest
     */
    protected $_httpRequest;

    /**
     * @var ApiResultErrorHandler
     */
    protected $_apiResultErrorHandler;

    /**
     * @param ApiClientHelper $apiClientHelper
     * @param HttpRequest $httpRequest
     * @param ApiResultErrorHandler $apiResultErrorHandler
     */
    public function __construct(
        ApiClientHelper $apiClientHelper,
        HttpRequest $httpRequest,
        ApiResultErrorHandler $apiResultErrorHandler
    ) {
        $this->_apiClientHelper = $apiClientHelper;
        $this->_httpRequest = $httpRequest;
        $this->_apiResultErrorHandler = $apiResultErrorHandler;
    }

    /**
     * @throws GraphQlHeaderException
     */
    protected function requireSessionHeader(): void
    {
        $headerName = \PostcodeEu\AddressValidation\Service\PostcodeApiClient::SESSION_HEADER_KEY;
        $headerValue = $this->_httpRequest->getHeader($headerName);
        if (empty($headerValue)) {
            throw new GraphQlHeaderException(__('%1 header not found.', $headerName));
        }
    }
}
