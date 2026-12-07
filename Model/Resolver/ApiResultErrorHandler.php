<?php

namespace PostcodeEu\AddressValidationGraphQl\Model\Resolver;

use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use PostcodeEu\AddressValidation\Helper\ApiClientHelper;
use PostcodeEu\AddressValidationGraphQl\Exception\GraphQlServiceUnavailableException;

/**
 * Converts an error result from ApiClientHelper into a GraphQL exception.
 */
class ApiResultErrorHandler
{
    /**
     * @var ApiClientHelper
     */
    protected $_apiClientHelper;

    /**
     * @param ApiClientHelper $apiClientHelper
     */
    public function __construct(
        ApiClientHelper $apiClientHelper
    ) {
        $this->_apiClientHelper = $apiClientHelper;
    }

    /**
     * Throw if the API result contains an error.
     *
     * The result doesn't say why it failed, so any error while the API is unavailable is reported as an outage.
     * This includes invalid input that ApiClientHelper rejects before calling the API, e.g. a malformed Dutch
     * postcode. The client gets the input error once the API is available again.
     *
     * @param array $result
     * @return void
     * @throws GraphQlServiceUnavailableException If the address API is temporarily unavailable.
     * @throws GraphQlInputException For any other error.
     */
    public function throwIfError(array $result): void
    {
        if (empty($result['error'])) {
            return;
        }

        if (!$this->_apiClientHelper->isApiAvailable()) {
            throw new GraphQlServiceUnavailableException(
                __('The address lookup service is temporarily unavailable.')
            );
        }

        throw new GraphQlInputException(__($result['message'] ?? 'Unknown error'));
    }
}
