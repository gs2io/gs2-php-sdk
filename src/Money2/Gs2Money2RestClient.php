<?php
/*
 * Copyright 2016 Game Server Services, Inc. or its affiliates. All Rights
 * Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */

namespace Gs2\Money2;

use Gs2\Core\AbstractGs2Client;
use Gs2\Core\Exception\Gs2Exception;
use Gs2\Core\Model\AsyncAction;
use Gs2\Core\Model\AsyncResult;
use Gs2\Core\Net\Gs2RestResponse;
use Gs2\Core\Net\Gs2RestSession;
use Gs2\Core\Net\Gs2RestSessionTask;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Response;


use Gs2\Money2\Request\DescribeNamespacesRequest;
use Gs2\Money2\Result\DescribeNamespacesResult;
use Gs2\Money2\Request\CreateNamespaceRequest;
use Gs2\Money2\Result\CreateNamespaceResult;
use Gs2\Money2\Request\GetNamespaceStatusRequest;
use Gs2\Money2\Result\GetNamespaceStatusResult;
use Gs2\Money2\Request\GetNamespaceRequest;
use Gs2\Money2\Result\GetNamespaceResult;
use Gs2\Money2\Request\UpdateNamespaceRequest;
use Gs2\Money2\Result\UpdateNamespaceResult;
use Gs2\Money2\Request\DeleteNamespaceRequest;
use Gs2\Money2\Result\DeleteNamespaceResult;
use Gs2\Money2\Request\GetServiceVersionRequest;
use Gs2\Money2\Result\GetServiceVersionResult;
use Gs2\Money2\Request\DumpUserDataByUserIdRequest;
use Gs2\Money2\Result\DumpUserDataByUserIdResult;
use Gs2\Money2\Request\CheckDumpUserDataByUserIdRequest;
use Gs2\Money2\Result\CheckDumpUserDataByUserIdResult;
use Gs2\Money2\Request\CleanUserDataByUserIdRequest;
use Gs2\Money2\Result\CleanUserDataByUserIdResult;
use Gs2\Money2\Request\CheckCleanUserDataByUserIdRequest;
use Gs2\Money2\Result\CheckCleanUserDataByUserIdResult;
use Gs2\Money2\Request\PrepareImportUserDataByUserIdRequest;
use Gs2\Money2\Result\PrepareImportUserDataByUserIdResult;
use Gs2\Money2\Request\ImportUserDataByUserIdRequest;
use Gs2\Money2\Result\ImportUserDataByUserIdResult;
use Gs2\Money2\Request\CheckImportUserDataByUserIdRequest;
use Gs2\Money2\Result\CheckImportUserDataByUserIdResult;
use Gs2\Money2\Request\DescribeWalletsRequest;
use Gs2\Money2\Result\DescribeWalletsResult;
use Gs2\Money2\Request\DescribeWalletsByUserIdRequest;
use Gs2\Money2\Result\DescribeWalletsByUserIdResult;
use Gs2\Money2\Request\GetWalletRequest;
use Gs2\Money2\Result\GetWalletResult;
use Gs2\Money2\Request\GetWalletByUserIdRequest;
use Gs2\Money2\Result\GetWalletByUserIdResult;
use Gs2\Money2\Request\DepositByUserIdRequest;
use Gs2\Money2\Result\DepositByUserIdResult;
use Gs2\Money2\Request\WithdrawRequest;
use Gs2\Money2\Result\WithdrawResult;
use Gs2\Money2\Request\WithdrawByUserIdRequest;
use Gs2\Money2\Result\WithdrawByUserIdResult;
use Gs2\Money2\Request\DepositByStampSheetRequest;
use Gs2\Money2\Result\DepositByStampSheetResult;
use Gs2\Money2\Request\WithdrawByStampTaskRequest;
use Gs2\Money2\Result\WithdrawByStampTaskResult;
use Gs2\Money2\Request\DescribeEventsByUserIdRequest;
use Gs2\Money2\Result\DescribeEventsByUserIdResult;
use Gs2\Money2\Request\GetEventByTransactionIdRequest;
use Gs2\Money2\Result\GetEventByTransactionIdResult;
use Gs2\Money2\Request\VerifyReceiptRequest;
use Gs2\Money2\Result\VerifyReceiptResult;
use Gs2\Money2\Request\VerifyReceiptByUserIdRequest;
use Gs2\Money2\Result\VerifyReceiptByUserIdResult;
use Gs2\Money2\Request\VerifyReceiptByStampTaskRequest;
use Gs2\Money2\Result\VerifyReceiptByStampTaskResult;
use Gs2\Money2\Request\DescribeSubscriptionStatusesRequest;
use Gs2\Money2\Result\DescribeSubscriptionStatusesResult;
use Gs2\Money2\Request\DescribeSubscriptionStatusesByUserIdRequest;
use Gs2\Money2\Result\DescribeSubscriptionStatusesByUserIdResult;
use Gs2\Money2\Request\GetSubscriptionStatusRequest;
use Gs2\Money2\Result\GetSubscriptionStatusResult;
use Gs2\Money2\Request\GetSubscriptionStatusByUserIdRequest;
use Gs2\Money2\Result\GetSubscriptionStatusByUserIdResult;
use Gs2\Money2\Request\AllocateSubscriptionStatusRequest;
use Gs2\Money2\Result\AllocateSubscriptionStatusResult;
use Gs2\Money2\Request\AllocateSubscriptionStatusByUserIdRequest;
use Gs2\Money2\Result\AllocateSubscriptionStatusByUserIdResult;
use Gs2\Money2\Request\TakeoverSubscriptionStatusRequest;
use Gs2\Money2\Result\TakeoverSubscriptionStatusResult;
use Gs2\Money2\Request\TakeoverSubscriptionStatusByUserIdRequest;
use Gs2\Money2\Result\TakeoverSubscriptionStatusByUserIdResult;
use Gs2\Money2\Request\DescribeRefundHistoriesByUserIdRequest;
use Gs2\Money2\Result\DescribeRefundHistoriesByUserIdResult;
use Gs2\Money2\Request\DescribeRefundHistoriesByDateRequest;
use Gs2\Money2\Result\DescribeRefundHistoriesByDateResult;
use Gs2\Money2\Request\GetRefundHistoryRequest;
use Gs2\Money2\Result\GetRefundHistoryResult;
use Gs2\Money2\Request\DescribeStoreContentModelsRequest;
use Gs2\Money2\Result\DescribeStoreContentModelsResult;
use Gs2\Money2\Request\GetStoreContentModelRequest;
use Gs2\Money2\Result\GetStoreContentModelResult;
use Gs2\Money2\Request\DescribeStoreContentModelMastersRequest;
use Gs2\Money2\Result\DescribeStoreContentModelMastersResult;
use Gs2\Money2\Request\CreateStoreContentModelMasterRequest;
use Gs2\Money2\Result\CreateStoreContentModelMasterResult;
use Gs2\Money2\Request\GetStoreContentModelMasterRequest;
use Gs2\Money2\Result\GetStoreContentModelMasterResult;
use Gs2\Money2\Request\UpdateStoreContentModelMasterRequest;
use Gs2\Money2\Result\UpdateStoreContentModelMasterResult;
use Gs2\Money2\Request\DeleteStoreContentModelMasterRequest;
use Gs2\Money2\Result\DeleteStoreContentModelMasterResult;
use Gs2\Money2\Request\DescribeStoreSubscriptionContentModelsRequest;
use Gs2\Money2\Result\DescribeStoreSubscriptionContentModelsResult;
use Gs2\Money2\Request\GetStoreSubscriptionContentModelRequest;
use Gs2\Money2\Result\GetStoreSubscriptionContentModelResult;
use Gs2\Money2\Request\DescribeStoreSubscriptionContentModelMastersRequest;
use Gs2\Money2\Result\DescribeStoreSubscriptionContentModelMastersResult;
use Gs2\Money2\Request\CreateStoreSubscriptionContentModelMasterRequest;
use Gs2\Money2\Result\CreateStoreSubscriptionContentModelMasterResult;
use Gs2\Money2\Request\GetStoreSubscriptionContentModelMasterRequest;
use Gs2\Money2\Result\GetStoreSubscriptionContentModelMasterResult;
use Gs2\Money2\Request\UpdateStoreSubscriptionContentModelMasterRequest;
use Gs2\Money2\Result\UpdateStoreSubscriptionContentModelMasterResult;
use Gs2\Money2\Request\DeleteStoreSubscriptionContentModelMasterRequest;
use Gs2\Money2\Result\DeleteStoreSubscriptionContentModelMasterResult;
use Gs2\Money2\Request\ExportMasterRequest;
use Gs2\Money2\Result\ExportMasterResult;
use Gs2\Money2\Request\GetCurrentModelMasterRequest;
use Gs2\Money2\Result\GetCurrentModelMasterResult;
use Gs2\Money2\Request\PreUpdateCurrentModelMasterRequest;
use Gs2\Money2\Result\PreUpdateCurrentModelMasterResult;
use Gs2\Money2\Request\UpdateCurrentModelMasterRequest;
use Gs2\Money2\Result\UpdateCurrentModelMasterResult;
use Gs2\Money2\Request\UpdateCurrentModelMasterFromGitHubRequest;
use Gs2\Money2\Result\UpdateCurrentModelMasterFromGitHubResult;
use Gs2\Money2\Request\DescribeDailyTransactionHistoriesByCurrencyRequest;
use Gs2\Money2\Result\DescribeDailyTransactionHistoriesByCurrencyResult;
use Gs2\Money2\Request\DescribeDailyTransactionHistoriesRequest;
use Gs2\Money2\Result\DescribeDailyTransactionHistoriesResult;
use Gs2\Money2\Request\GetDailyTransactionHistoryRequest;
use Gs2\Money2\Result\GetDailyTransactionHistoryResult;
use Gs2\Money2\Request\DescribeUnusedBalancesRequest;
use Gs2\Money2\Result\DescribeUnusedBalancesResult;
use Gs2\Money2\Request\GetUnusedBalanceRequest;
use Gs2\Money2\Result\GetUnusedBalanceResult;

class DescribeNamespacesTask extends Gs2RestSessionTask {

    /**
     * @var DescribeNamespacesRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeNamespacesTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeNamespacesRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeNamespacesRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeNamespacesResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/";

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getNamePrefix() !== null) {
            $queryStrings["namePrefix"] = $this->request->getNamePrefix();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class CreateNamespaceTask extends Gs2RestSessionTask {

    /**
     * @var CreateNamespaceRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CreateNamespaceTask constructor.
     * @param Gs2RestSession $session
     * @param CreateNamespaceRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CreateNamespaceRequest $request
    ) {
        parent::__construct(
            $session,
            CreateNamespaceResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/";

        $json = [];
        if ($this->request->getName() !== null) {
            $json["name"] = $this->request->getName();
        }
        if ($this->request->getCurrencyUsagePriority() !== null) {
            $json["currencyUsagePriority"] = $this->request->getCurrencyUsagePriority();
        }
        if ($this->request->getDescription() !== null) {
            $json["description"] = $this->request->getDescription();
        }
        if ($this->request->getTransactionSetting() !== null) {
            $json["transactionSetting"] = $this->request->getTransactionSetting()->toJson();
        }
        if ($this->request->getTransactionSettingV2() !== null) {
            $json["transactionSettingV2"] = $this->request->getTransactionSettingV2()->toJson();
        }
        if ($this->request->getSharedFreeCurrency() !== null) {
            $json["sharedFreeCurrency"] = $this->request->getSharedFreeCurrency();
        }
        if ($this->request->getPlatformSetting() !== null) {
            $json["platformSetting"] = $this->request->getPlatformSetting()->toJson();
        }
        if ($this->request->getDepositBalanceScript() !== null) {
            $json["depositBalanceScript"] = $this->request->getDepositBalanceScript()->toJson();
        }
        if ($this->request->getWithdrawBalanceScript() !== null) {
            $json["withdrawBalanceScript"] = $this->request->getWithdrawBalanceScript()->toJson();
        }
        if ($this->request->getVerifyReceiptScript() !== null) {
            $json["verifyReceiptScript"] = $this->request->getVerifyReceiptScript()->toJson();
        }
        if ($this->request->getSubscribeScript() !== null) {
            $json["subscribeScript"] = $this->request->getSubscribeScript();
        }
        if ($this->request->getRenewScript() !== null) {
            $json["renewScript"] = $this->request->getRenewScript();
        }
        if ($this->request->getUnsubscribeScript() !== null) {
            $json["unsubscribeScript"] = $this->request->getUnsubscribeScript();
        }
        if ($this->request->getTakeOverScript() !== null) {
            $json["takeOverScript"] = $this->request->getTakeOverScript()->toJson();
        }
        if ($this->request->getRefundScript() !== null) {
            $json["refundScript"] = $this->request->getRefundScript();
        }
        if ($this->request->getChangeSubscriptionStatusNotification() !== null) {
            $json["changeSubscriptionStatusNotification"] = $this->request->getChangeSubscriptionStatusNotification()->toJson();
        }
        if ($this->request->getLogSetting() !== null) {
            $json["logSetting"] = $this->request->getLogSetting()->toJson();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetNamespaceStatusTask extends Gs2RestSessionTask {

    /**
     * @var GetNamespaceStatusRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetNamespaceStatusTask constructor.
     * @param Gs2RestSession $session
     * @param GetNamespaceStatusRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetNamespaceStatusRequest $request
    ) {
        parent::__construct(
            $session,
            GetNamespaceStatusResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/status";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetNamespaceTask extends Gs2RestSessionTask {

    /**
     * @var GetNamespaceRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetNamespaceTask constructor.
     * @param Gs2RestSession $session
     * @param GetNamespaceRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetNamespaceRequest $request
    ) {
        parent::__construct(
            $session,
            GetNamespaceResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class UpdateNamespaceTask extends Gs2RestSessionTask {

    /**
     * @var UpdateNamespaceRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateNamespaceTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateNamespaceRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateNamespaceRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateNamespaceResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getCurrencyUsagePriority() !== null) {
            $json["currencyUsagePriority"] = $this->request->getCurrencyUsagePriority();
        }
        if ($this->request->getDescription() !== null) {
            $json["description"] = $this->request->getDescription();
        }
        if ($this->request->getTransactionSetting() !== null) {
            $json["transactionSetting"] = $this->request->getTransactionSetting()->toJson();
        }
        if ($this->request->getTransactionSettingV2() !== null) {
            $json["transactionSettingV2"] = $this->request->getTransactionSettingV2()->toJson();
        }
        if ($this->request->getPlatformSetting() !== null) {
            $json["platformSetting"] = $this->request->getPlatformSetting()->toJson();
        }
        if ($this->request->getDepositBalanceScript() !== null) {
            $json["depositBalanceScript"] = $this->request->getDepositBalanceScript()->toJson();
        }
        if ($this->request->getWithdrawBalanceScript() !== null) {
            $json["withdrawBalanceScript"] = $this->request->getWithdrawBalanceScript()->toJson();
        }
        if ($this->request->getVerifyReceiptScript() !== null) {
            $json["verifyReceiptScript"] = $this->request->getVerifyReceiptScript()->toJson();
        }
        if ($this->request->getSubscribeScript() !== null) {
            $json["subscribeScript"] = $this->request->getSubscribeScript();
        }
        if ($this->request->getRenewScript() !== null) {
            $json["renewScript"] = $this->request->getRenewScript();
        }
        if ($this->request->getUnsubscribeScript() !== null) {
            $json["unsubscribeScript"] = $this->request->getUnsubscribeScript();
        }
        if ($this->request->getTakeOverScript() !== null) {
            $json["takeOverScript"] = $this->request->getTakeOverScript()->toJson();
        }
        if ($this->request->getRefundScript() !== null) {
            $json["refundScript"] = $this->request->getRefundScript();
        }
        if ($this->request->getChangeSubscriptionStatusNotification() !== null) {
            $json["changeSubscriptionStatusNotification"] = $this->request->getChangeSubscriptionStatusNotification()->toJson();
        }
        if ($this->request->getLogSetting() !== null) {
            $json["logSetting"] = $this->request->getLogSetting()->toJson();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("PUT")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DeleteNamespaceTask extends Gs2RestSessionTask {

    /**
     * @var DeleteNamespaceRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DeleteNamespaceTask constructor.
     * @param Gs2RestSession $session
     * @param DeleteNamespaceRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DeleteNamespaceRequest $request
    ) {
        parent::__construct(
            $session,
            DeleteNamespaceResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("DELETE")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetServiceVersionTask extends Gs2RestSessionTask {

    /**
     * @var GetServiceVersionRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetServiceVersionTask constructor.
     * @param Gs2RestSession $session
     * @param GetServiceVersionRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetServiceVersionRequest $request
    ) {
        parent::__construct(
            $session,
            GetServiceVersionResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/version";

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DumpUserDataByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DumpUserDataByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DumpUserDataByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DumpUserDataByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DumpUserDataByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DumpUserDataByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/dump/user/{userId}";

        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $json = [];
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class CheckDumpUserDataByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var CheckDumpUserDataByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CheckDumpUserDataByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param CheckDumpUserDataByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CheckDumpUserDataByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            CheckDumpUserDataByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/dump/user/{userId}";

        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class CleanUserDataByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var CleanUserDataByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CleanUserDataByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param CleanUserDataByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CleanUserDataByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            CleanUserDataByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/clean/user/{userId}";

        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $json = [];
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class CheckCleanUserDataByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var CheckCleanUserDataByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CheckCleanUserDataByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param CheckCleanUserDataByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CheckCleanUserDataByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            CheckCleanUserDataByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/clean/user/{userId}";

        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class PrepareImportUserDataByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var PrepareImportUserDataByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * PrepareImportUserDataByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param PrepareImportUserDataByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        PrepareImportUserDataByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            PrepareImportUserDataByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/import/user/{userId}/prepare";

        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $json = [];
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class ImportUserDataByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var ImportUserDataByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * ImportUserDataByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param ImportUserDataByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        ImportUserDataByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            ImportUserDataByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/import/user/{userId}";

        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $json = [];
        if ($this->request->getUploadToken() !== null) {
            $json["uploadToken"] = $this->request->getUploadToken();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class CheckImportUserDataByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var CheckImportUserDataByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CheckImportUserDataByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param CheckImportUserDataByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CheckImportUserDataByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            CheckImportUserDataByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/import/user/{userId}/{uploadToken}";

        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{uploadToken}", $this->request->getUploadToken() === null|| strlen($this->request->getUploadToken()) == 0 ? "null" : $this->request->getUploadToken(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class DescribeWalletsTask extends Gs2RestSessionTask {

    /**
     * @var DescribeWalletsRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeWalletsTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeWalletsRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeWalletsRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeWalletsResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/wallet";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getAccessToken() !== null) {
            $this->builder->setHeader("X-GS2-ACCESS-TOKEN", $this->request->getAccessToken());
        }

        return parent::executeImpl();
    }
}

class DescribeWalletsByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DescribeWalletsByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeWalletsByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeWalletsByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeWalletsByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeWalletsByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/wallet";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class GetWalletTask extends Gs2RestSessionTask {

    /**
     * @var GetWalletRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetWalletTask constructor.
     * @param Gs2RestSession $session
     * @param GetWalletRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetWalletRequest $request
    ) {
        parent::__construct(
            $session,
            GetWalletResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/wallet/{slot}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{slot}", $this->request->getSlot() === null ? "null" : $this->request->getSlot(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getAccessToken() !== null) {
            $this->builder->setHeader("X-GS2-ACCESS-TOKEN", $this->request->getAccessToken());
        }

        return parent::executeImpl();
    }
}

class GetWalletByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var GetWalletByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetWalletByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param GetWalletByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetWalletByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            GetWalletByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/wallet/{slot}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{slot}", $this->request->getSlot() === null ? "null" : $this->request->getSlot(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class DepositByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DepositByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DepositByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DepositByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DepositByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DepositByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/wallet/{slot}/deposit";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{slot}", $this->request->getSlot() === null ? "null" : $this->request->getSlot(), $url);

        $json = [];
        if ($this->request->getDepositTransactions() !== null) {
            $array = [];
            foreach ($this->request->getDepositTransactions() as $item)
            {
                array_push($array, $item->toJson());
            }
            $json["depositTransactions"] = $array;
        }
        if ($this->request->getIgnoreBuff() !== null) {
            $json["ignoreBuff"] = $this->request->getIgnoreBuff();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getDuplicationAvoider() !== null) {
            $this->builder->setHeader("X-GS2-DUPLICATION-AVOIDER", $this->request->getDuplicationAvoider());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class WithdrawTask extends Gs2RestSessionTask {

    /**
     * @var WithdrawRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * WithdrawTask constructor.
     * @param Gs2RestSession $session
     * @param WithdrawRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        WithdrawRequest $request
    ) {
        parent::__construct(
            $session,
            WithdrawResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/wallet/{slot}/withdraw";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{slot}", $this->request->getSlot() === null ? "null" : $this->request->getSlot(), $url);

        $json = [];
        if ($this->request->getWithdrawCount() !== null) {
            $json["withdrawCount"] = $this->request->getWithdrawCount();
        }
        if ($this->request->getPaidOnly() !== null) {
            $json["paidOnly"] = $this->request->getPaidOnly();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getAccessToken() !== null) {
            $this->builder->setHeader("X-GS2-ACCESS-TOKEN", $this->request->getAccessToken());
        }
        if ($this->request->getDuplicationAvoider() !== null) {
            $this->builder->setHeader("X-GS2-DUPLICATION-AVOIDER", $this->request->getDuplicationAvoider());
        }

        return parent::executeImpl();
    }
}

class WithdrawByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var WithdrawByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * WithdrawByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param WithdrawByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        WithdrawByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            WithdrawByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/wallet/{slot}/withdraw";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{slot}", $this->request->getSlot() === null ? "null" : $this->request->getSlot(), $url);

        $json = [];
        if ($this->request->getWithdrawCount() !== null) {
            $json["withdrawCount"] = $this->request->getWithdrawCount();
        }
        if ($this->request->getPaidOnly() !== null) {
            $json["paidOnly"] = $this->request->getPaidOnly();
        }
        if ($this->request->getIgnoreBuff() !== null) {
            $json["ignoreBuff"] = $this->request->getIgnoreBuff();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getDuplicationAvoider() !== null) {
            $this->builder->setHeader("X-GS2-DUPLICATION-AVOIDER", $this->request->getDuplicationAvoider());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class DepositByStampSheetTask extends Gs2RestSessionTask {

    /**
     * @var DepositByStampSheetRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DepositByStampSheetTask constructor.
     * @param Gs2RestSession $session
     * @param DepositByStampSheetRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DepositByStampSheetRequest $request
    ) {
        parent::__construct(
            $session,
            DepositByStampSheetResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/stamp/deposit";

        $json = [];
        if ($this->request->getStampSheet() !== null) {
            $json["stampSheet"] = $this->request->getStampSheet();
        }
        if ($this->request->getKeyId() !== null) {
            $json["keyId"] = $this->request->getKeyId();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class WithdrawByStampTaskTask extends Gs2RestSessionTask {

    /**
     * @var WithdrawByStampTaskRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * WithdrawByStampTaskTask constructor.
     * @param Gs2RestSession $session
     * @param WithdrawByStampTaskRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        WithdrawByStampTaskRequest $request
    ) {
        parent::__construct(
            $session,
            WithdrawByStampTaskResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/stamp/withdraw";

        $json = [];
        if ($this->request->getStampTask() !== null) {
            $json["stampTask"] = $this->request->getStampTask();
        }
        if ($this->request->getKeyId() !== null) {
            $json["keyId"] = $this->request->getKeyId();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DescribeEventsByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DescribeEventsByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeEventsByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeEventsByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeEventsByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeEventsByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/event/user/{userId}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getBegin() !== null) {
            $queryStrings["begin"] = $this->request->getBegin();
        }
        if ($this->request->getEnd() !== null) {
            $queryStrings["end"] = $this->request->getEnd();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class GetEventByTransactionIdTask extends Gs2RestSessionTask {

    /**
     * @var GetEventByTransactionIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetEventByTransactionIdTask constructor.
     * @param Gs2RestSession $session
     * @param GetEventByTransactionIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetEventByTransactionIdRequest $request
    ) {
        parent::__construct(
            $session,
            GetEventByTransactionIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/event/{transactionId}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{transactionId}", $this->request->getTransactionId() === null|| strlen($this->request->getTransactionId()) == 0 ? "null" : $this->request->getTransactionId(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class VerifyReceiptTask extends Gs2RestSessionTask {

    /**
     * @var VerifyReceiptRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * VerifyReceiptTask constructor.
     * @param Gs2RestSession $session
     * @param VerifyReceiptRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        VerifyReceiptRequest $request
    ) {
        parent::__construct(
            $session,
            VerifyReceiptResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/content/{contentName}/receipt/verify";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $json = [];
        if ($this->request->getReceipt() !== null) {
            $json["receipt"] = $this->request->getReceipt()->toJson();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getAccessToken() !== null) {
            $this->builder->setHeader("X-GS2-ACCESS-TOKEN", $this->request->getAccessToken());
        }
        if ($this->request->getDuplicationAvoider() !== null) {
            $this->builder->setHeader("X-GS2-DUPLICATION-AVOIDER", $this->request->getDuplicationAvoider());
        }

        return parent::executeImpl();
    }
}

class VerifyReceiptByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var VerifyReceiptByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * VerifyReceiptByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param VerifyReceiptByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        VerifyReceiptByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            VerifyReceiptByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/content/{contentName}/receipt/verify";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $json = [];
        if ($this->request->getReceipt() !== null) {
            $json["receipt"] = $this->request->getReceipt()->toJson();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getDuplicationAvoider() !== null) {
            $this->builder->setHeader("X-GS2-DUPLICATION-AVOIDER", $this->request->getDuplicationAvoider());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class VerifyReceiptByStampTaskTask extends Gs2RestSessionTask {

    /**
     * @var VerifyReceiptByStampTaskRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * VerifyReceiptByStampTaskTask constructor.
     * @param Gs2RestSession $session
     * @param VerifyReceiptByStampTaskRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        VerifyReceiptByStampTaskRequest $request
    ) {
        parent::__construct(
            $session,
            VerifyReceiptByStampTaskResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/stamp/receipt/verify";

        $json = [];
        if ($this->request->getStampTask() !== null) {
            $json["stampTask"] = $this->request->getStampTask();
        }
        if ($this->request->getKeyId() !== null) {
            $json["keyId"] = $this->request->getKeyId();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DescribeSubscriptionStatusesTask extends Gs2RestSessionTask {

    /**
     * @var DescribeSubscriptionStatusesRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeSubscriptionStatusesTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeSubscriptionStatusesRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeSubscriptionStatusesRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeSubscriptionStatusesResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/subscription";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getAccessToken() !== null) {
            $this->builder->setHeader("X-GS2-ACCESS-TOKEN", $this->request->getAccessToken());
        }

        return parent::executeImpl();
    }
}

class DescribeSubscriptionStatusesByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DescribeSubscriptionStatusesByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeSubscriptionStatusesByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeSubscriptionStatusesByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeSubscriptionStatusesByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeSubscriptionStatusesByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/subscription";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class GetSubscriptionStatusTask extends Gs2RestSessionTask {

    /**
     * @var GetSubscriptionStatusRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetSubscriptionStatusTask constructor.
     * @param Gs2RestSession $session
     * @param GetSubscriptionStatusRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetSubscriptionStatusRequest $request
    ) {
        parent::__construct(
            $session,
            GetSubscriptionStatusResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/subscription/{contentName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getAccessToken() !== null) {
            $this->builder->setHeader("X-GS2-ACCESS-TOKEN", $this->request->getAccessToken());
        }

        return parent::executeImpl();
    }
}

class GetSubscriptionStatusByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var GetSubscriptionStatusByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetSubscriptionStatusByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param GetSubscriptionStatusByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetSubscriptionStatusByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            GetSubscriptionStatusByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/subscription/{contentName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class AllocateSubscriptionStatusTask extends Gs2RestSessionTask {

    /**
     * @var AllocateSubscriptionStatusRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * AllocateSubscriptionStatusTask constructor.
     * @param Gs2RestSession $session
     * @param AllocateSubscriptionStatusRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        AllocateSubscriptionStatusRequest $request
    ) {
        parent::__construct(
            $session,
            AllocateSubscriptionStatusResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/allocate/subscription";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getReceipt() !== null) {
            $json["receipt"] = $this->request->getReceipt();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getAccessToken() !== null) {
            $this->builder->setHeader("X-GS2-ACCESS-TOKEN", $this->request->getAccessToken());
        }
        if ($this->request->getDuplicationAvoider() !== null) {
            $this->builder->setHeader("X-GS2-DUPLICATION-AVOIDER", $this->request->getDuplicationAvoider());
        }

        return parent::executeImpl();
    }
}

class AllocateSubscriptionStatusByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var AllocateSubscriptionStatusByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * AllocateSubscriptionStatusByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param AllocateSubscriptionStatusByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        AllocateSubscriptionStatusByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            AllocateSubscriptionStatusByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/allocate/subscription";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $json = [];
        if ($this->request->getReceipt() !== null) {
            $json["receipt"] = $this->request->getReceipt();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getDuplicationAvoider() !== null) {
            $this->builder->setHeader("X-GS2-DUPLICATION-AVOIDER", $this->request->getDuplicationAvoider());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class TakeoverSubscriptionStatusTask extends Gs2RestSessionTask {

    /**
     * @var TakeoverSubscriptionStatusRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * TakeoverSubscriptionStatusTask constructor.
     * @param Gs2RestSession $session
     * @param TakeoverSubscriptionStatusRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        TakeoverSubscriptionStatusRequest $request
    ) {
        parent::__construct(
            $session,
            TakeoverSubscriptionStatusResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/takeover/subscription";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getReceipt() !== null) {
            $json["receipt"] = $this->request->getReceipt();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getAccessToken() !== null) {
            $this->builder->setHeader("X-GS2-ACCESS-TOKEN", $this->request->getAccessToken());
        }
        if ($this->request->getDuplicationAvoider() !== null) {
            $this->builder->setHeader("X-GS2-DUPLICATION-AVOIDER", $this->request->getDuplicationAvoider());
        }

        return parent::executeImpl();
    }
}

class TakeoverSubscriptionStatusByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var TakeoverSubscriptionStatusByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * TakeoverSubscriptionStatusByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param TakeoverSubscriptionStatusByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        TakeoverSubscriptionStatusByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            TakeoverSubscriptionStatusByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/takeover/subscription";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $json = [];
        if ($this->request->getReceipt() !== null) {
            $json["receipt"] = $this->request->getReceipt();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getDuplicationAvoider() !== null) {
            $this->builder->setHeader("X-GS2-DUPLICATION-AVOIDER", $this->request->getDuplicationAvoider());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class DescribeRefundHistoriesByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DescribeRefundHistoriesByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeRefundHistoriesByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeRefundHistoriesByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeRefundHistoriesByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeRefundHistoriesByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/refund/user/{userId}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class DescribeRefundHistoriesByDateTask extends Gs2RestSessionTask {

    /**
     * @var DescribeRefundHistoriesByDateRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeRefundHistoriesByDateTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeRefundHistoriesByDateRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeRefundHistoriesByDateRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeRefundHistoriesByDateResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/refund/date/{year}/{month}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{year}", $this->request->getYear() === null ? "null" : $this->request->getYear(), $url);
        $url = str_replace("{month}", $this->request->getMonth() === null ? "null" : $this->request->getMonth(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getDay() !== null) {
            $queryStrings["day"] = $this->request->getDay();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetRefundHistoryTask extends Gs2RestSessionTask {

    /**
     * @var GetRefundHistoryRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetRefundHistoryTask constructor.
     * @param Gs2RestSession $session
     * @param GetRefundHistoryRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetRefundHistoryRequest $request
    ) {
        parent::__construct(
            $session,
            GetRefundHistoryResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/refund/{transactionId}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{transactionId}", $this->request->getTransactionId() === null|| strlen($this->request->getTransactionId()) == 0 ? "null" : $this->request->getTransactionId(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DescribeStoreContentModelsTask extends Gs2RestSessionTask {

    /**
     * @var DescribeStoreContentModelsRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeStoreContentModelsTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeStoreContentModelsRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeStoreContentModelsRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeStoreContentModelsResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/model/content";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetStoreContentModelTask extends Gs2RestSessionTask {

    /**
     * @var GetStoreContentModelRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetStoreContentModelTask constructor.
     * @param Gs2RestSession $session
     * @param GetStoreContentModelRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetStoreContentModelRequest $request
    ) {
        parent::__construct(
            $session,
            GetStoreContentModelResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/model/content/{contentName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DescribeStoreContentModelMastersTask extends Gs2RestSessionTask {

    /**
     * @var DescribeStoreContentModelMastersRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeStoreContentModelMastersTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeStoreContentModelMastersRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeStoreContentModelMastersRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeStoreContentModelMastersResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getNamePrefix() !== null) {
            $queryStrings["namePrefix"] = $this->request->getNamePrefix();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class CreateStoreContentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var CreateStoreContentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CreateStoreContentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param CreateStoreContentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CreateStoreContentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            CreateStoreContentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getName() !== null) {
            $json["name"] = $this->request->getName();
        }
        if ($this->request->getDescription() !== null) {
            $json["description"] = $this->request->getDescription();
        }
        if ($this->request->getMetadata() !== null) {
            $json["metadata"] = $this->request->getMetadata();
        }
        if ($this->request->getAppleAppStore() !== null) {
            $json["appleAppStore"] = $this->request->getAppleAppStore()->toJson();
        }
        if ($this->request->getGooglePlay() !== null) {
            $json["googlePlay"] = $this->request->getGooglePlay()->toJson();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetStoreContentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var GetStoreContentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetStoreContentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param GetStoreContentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetStoreContentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            GetStoreContentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/{contentName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class UpdateStoreContentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var UpdateStoreContentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateStoreContentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateStoreContentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateStoreContentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateStoreContentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/{contentName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $json = [];
        if ($this->request->getDescription() !== null) {
            $json["description"] = $this->request->getDescription();
        }
        if ($this->request->getMetadata() !== null) {
            $json["metadata"] = $this->request->getMetadata();
        }
        if ($this->request->getAppleAppStore() !== null) {
            $json["appleAppStore"] = $this->request->getAppleAppStore()->toJson();
        }
        if ($this->request->getGooglePlay() !== null) {
            $json["googlePlay"] = $this->request->getGooglePlay()->toJson();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("PUT")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DeleteStoreContentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var DeleteStoreContentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DeleteStoreContentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param DeleteStoreContentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DeleteStoreContentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            DeleteStoreContentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/{contentName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("DELETE")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DescribeStoreSubscriptionContentModelsTask extends Gs2RestSessionTask {

    /**
     * @var DescribeStoreSubscriptionContentModelsRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeStoreSubscriptionContentModelsTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeStoreSubscriptionContentModelsRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeStoreSubscriptionContentModelsRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeStoreSubscriptionContentModelsResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/model/subscription/content";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetStoreSubscriptionContentModelTask extends Gs2RestSessionTask {

    /**
     * @var GetStoreSubscriptionContentModelRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetStoreSubscriptionContentModelTask constructor.
     * @param Gs2RestSession $session
     * @param GetStoreSubscriptionContentModelRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetStoreSubscriptionContentModelRequest $request
    ) {
        parent::__construct(
            $session,
            GetStoreSubscriptionContentModelResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/model/subscription/content/{contentName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DescribeStoreSubscriptionContentModelMastersTask extends Gs2RestSessionTask {

    /**
     * @var DescribeStoreSubscriptionContentModelMastersRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeStoreSubscriptionContentModelMastersTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeStoreSubscriptionContentModelMastersRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeStoreSubscriptionContentModelMastersRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeStoreSubscriptionContentModelMastersResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/subscription";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getNamePrefix() !== null) {
            $queryStrings["namePrefix"] = $this->request->getNamePrefix();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class CreateStoreSubscriptionContentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var CreateStoreSubscriptionContentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CreateStoreSubscriptionContentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param CreateStoreSubscriptionContentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CreateStoreSubscriptionContentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            CreateStoreSubscriptionContentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/subscription";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getName() !== null) {
            $json["name"] = $this->request->getName();
        }
        if ($this->request->getDescription() !== null) {
            $json["description"] = $this->request->getDescription();
        }
        if ($this->request->getMetadata() !== null) {
            $json["metadata"] = $this->request->getMetadata();
        }
        if ($this->request->getScheduleNamespaceId() !== null) {
            $json["scheduleNamespaceId"] = $this->request->getScheduleNamespaceId();
        }
        if ($this->request->getTriggerName() !== null) {
            $json["triggerName"] = $this->request->getTriggerName();
        }
        if ($this->request->getTriggerExtendMode() !== null) {
            $json["triggerExtendMode"] = $this->request->getTriggerExtendMode();
        }
        if ($this->request->getRollupHour() !== null) {
            $json["rollupHour"] = $this->request->getRollupHour();
        }
        if ($this->request->getTriggerStartMode() !== null) {
            $json["triggerStartMode"] = $this->request->getTriggerStartMode();
        }
        if ($this->request->getReallocateSpanDays() !== null) {
            $json["reallocateSpanDays"] = $this->request->getReallocateSpanDays();
        }
        if ($this->request->getAppleAppStore() !== null) {
            $json["appleAppStore"] = $this->request->getAppleAppStore()->toJson();
        }
        if ($this->request->getGooglePlay() !== null) {
            $json["googlePlay"] = $this->request->getGooglePlay()->toJson();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetStoreSubscriptionContentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var GetStoreSubscriptionContentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetStoreSubscriptionContentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param GetStoreSubscriptionContentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetStoreSubscriptionContentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            GetStoreSubscriptionContentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/subscription/{contentName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class UpdateStoreSubscriptionContentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var UpdateStoreSubscriptionContentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateStoreSubscriptionContentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateStoreSubscriptionContentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateStoreSubscriptionContentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateStoreSubscriptionContentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/subscription/{contentName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $json = [];
        if ($this->request->getDescription() !== null) {
            $json["description"] = $this->request->getDescription();
        }
        if ($this->request->getMetadata() !== null) {
            $json["metadata"] = $this->request->getMetadata();
        }
        if ($this->request->getScheduleNamespaceId() !== null) {
            $json["scheduleNamespaceId"] = $this->request->getScheduleNamespaceId();
        }
        if ($this->request->getTriggerName() !== null) {
            $json["triggerName"] = $this->request->getTriggerName();
        }
        if ($this->request->getTriggerExtendMode() !== null) {
            $json["triggerExtendMode"] = $this->request->getTriggerExtendMode();
        }
        if ($this->request->getRollupHour() !== null) {
            $json["rollupHour"] = $this->request->getRollupHour();
        }
        if ($this->request->getTriggerStartMode() !== null) {
            $json["triggerStartMode"] = $this->request->getTriggerStartMode();
        }
        if ($this->request->getReallocateSpanDays() !== null) {
            $json["reallocateSpanDays"] = $this->request->getReallocateSpanDays();
        }
        if ($this->request->getAppleAppStore() !== null) {
            $json["appleAppStore"] = $this->request->getAppleAppStore()->toJson();
        }
        if ($this->request->getGooglePlay() !== null) {
            $json["googlePlay"] = $this->request->getGooglePlay()->toJson();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("PUT")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DeleteStoreSubscriptionContentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var DeleteStoreSubscriptionContentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DeleteStoreSubscriptionContentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param DeleteStoreSubscriptionContentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DeleteStoreSubscriptionContentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            DeleteStoreSubscriptionContentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/subscription/{contentName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{contentName}", $this->request->getContentName() === null|| strlen($this->request->getContentName()) == 0 ? "null" : $this->request->getContentName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("DELETE")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class ExportMasterTask extends Gs2RestSessionTask {

    /**
     * @var ExportMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * ExportMasterTask constructor.
     * @param Gs2RestSession $session
     * @param ExportMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        ExportMasterRequest $request
    ) {
        parent::__construct(
            $session,
            ExportMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/export";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetCurrentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var GetCurrentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetCurrentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param GetCurrentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetCurrentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            GetCurrentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class PreUpdateCurrentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var PreUpdateCurrentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * PreUpdateCurrentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param PreUpdateCurrentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        PreUpdateCurrentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            PreUpdateCurrentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("POST")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class UpdateCurrentModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var UpdateCurrentModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateCurrentModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateCurrentModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateCurrentModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateCurrentModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {
        if ($this->request->getSettings() !== null) {
            $req = new PreUpdateCurrentModelMasterRequest();
            if ($this->request->getContextStack() !== null) {
                $req->setContextStack($this->request->getContextStack());
            }
            if ($this->request->getNamespaceName() !== null) {
                $req->setNamespaceName($this->request->getNamespaceName());
            }
            $task = new PreUpdateCurrentModelMasterTask(
                $this->session,
                $req
            );
            /** @var PreUpdateCurrentModelMasterResult $res */
            $res = $this->session->execute($task)->wait();

            (new \GuzzleHttp\Client())
                ->put($res->getUploadUrl(), [
                    'timeout' => 60,
                    'body' => $this->request->getSettings(),
                    'headers' => [
                        "Content-Type" => "application/json",
                    ],
                ]);
            $this->request = $this->request
                ->withMode("preUpload")
                ->withUploadToken($res->getUploadToken())
                ->withSettings(null);
        }

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getMode() !== null) {
            $json["mode"] = $this->request->getMode();
        }
        if ($this->request->getSettings() !== null) {
            $json["settings"] = $this->request->getSettings();
        }
        if ($this->request->getUploadToken() !== null) {
            $json["uploadToken"] = $this->request->getUploadToken();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("PUT")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class UpdateCurrentModelMasterFromGitHubTask extends Gs2RestSessionTask {

    /**
     * @var UpdateCurrentModelMasterFromGitHubRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateCurrentModelMasterFromGitHubTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateCurrentModelMasterFromGitHubRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateCurrentModelMasterFromGitHubRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateCurrentModelMasterFromGitHubResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/from_git_hub";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getCheckoutSetting() !== null) {
            $json["checkoutSetting"] = $this->request->getCheckoutSetting()->toJson();
        }
        if ($this->request->getContextStack() !== null) {
            $json["contextStack"] = $this->request->getContextStack();
        }

        $this->builder->setBody($json);

        $this->builder->setMethod("PUT")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DescribeDailyTransactionHistoriesByCurrencyTask extends Gs2RestSessionTask {

    /**
     * @var DescribeDailyTransactionHistoriesByCurrencyRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeDailyTransactionHistoriesByCurrencyTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeDailyTransactionHistoriesByCurrencyRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeDailyTransactionHistoriesByCurrencyRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeDailyTransactionHistoriesByCurrencyResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/transaction/daily/currency/{currency}/date/{year}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{currency}", $this->request->getCurrency() === null|| strlen($this->request->getCurrency()) == 0 ? "null" : $this->request->getCurrency(), $url);
        $url = str_replace("{year}", $this->request->getYear() === null ? "null" : $this->request->getYear(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getMonth() !== null) {
            $queryStrings["month"] = $this->request->getMonth();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DescribeDailyTransactionHistoriesTask extends Gs2RestSessionTask {

    /**
     * @var DescribeDailyTransactionHistoriesRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeDailyTransactionHistoriesTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeDailyTransactionHistoriesRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeDailyTransactionHistoriesRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeDailyTransactionHistoriesResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/transaction/daily/{year}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{year}", $this->request->getYear() === null ? "null" : $this->request->getYear(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getMonth() !== null) {
            $queryStrings["month"] = $this->request->getMonth();
        }
        if ($this->request->getDay() !== null) {
            $queryStrings["day"] = $this->request->getDay();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetDailyTransactionHistoryTask extends Gs2RestSessionTask {

    /**
     * @var GetDailyTransactionHistoryRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetDailyTransactionHistoryTask constructor.
     * @param Gs2RestSession $session
     * @param GetDailyTransactionHistoryRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetDailyTransactionHistoryRequest $request
    ) {
        parent::__construct(
            $session,
            GetDailyTransactionHistoryResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/transaction/daily/{year}/{month}/{day}/currency/{currency}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{year}", $this->request->getYear() === null ? "null" : $this->request->getYear(), $url);
        $url = str_replace("{month}", $this->request->getMonth() === null ? "null" : $this->request->getMonth(), $url);
        $url = str_replace("{day}", $this->request->getDay() === null ? "null" : $this->request->getDay(), $url);
        $url = str_replace("{currency}", $this->request->getCurrency() === null|| strlen($this->request->getCurrency()) == 0 ? "null" : $this->request->getCurrency(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class DescribeUnusedBalancesTask extends Gs2RestSessionTask {

    /**
     * @var DescribeUnusedBalancesRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeUnusedBalancesTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeUnusedBalancesRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeUnusedBalancesRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeUnusedBalancesResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/balance/unused";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getPageToken() !== null) {
            $queryStrings["pageToken"] = $this->request->getPageToken();
        }
        if ($this->request->getLimit() !== null) {
            $queryStrings["limit"] = $this->request->getLimit();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

class GetUnusedBalanceTask extends Gs2RestSessionTask {

    /**
     * @var GetUnusedBalanceRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetUnusedBalanceTask constructor.
     * @param Gs2RestSession $session
     * @param GetUnusedBalanceRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetUnusedBalanceRequest $request
    ) {
        parent::__construct(
            $session,
            GetUnusedBalanceResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "money2", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/balance/unused/{currency}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{currency}", $this->request->getCurrency() === null|| strlen($this->request->getCurrency()) == 0 ? "null" : $this->request->getCurrency(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }

        if (count($queryStrings) > 0) {
            $url .= '?'. http_build_query($queryStrings);
        }

        $this->builder->setMethod("GET")
            ->setUrl($url)
            ->setHeader("Content-Type", "application/json")
            ->setHttpResponseHandler($this);

        if ($this->request->getRequestId() !== null) {
            $this->builder->setHeader("X-GS2-REQUEST-ID", $this->request->getRequestId());
        }

        return parent::executeImpl();
    }
}

/**
 * GS2-Money2 API client
 *
 * @see https://docs.gs2.io/api_reference/money2/sdk/
 */
class Gs2Money2RestClient extends AbstractGs2Client {

	public function __construct(Gs2RestSession $session) {
		parent::__construct($session);
	}

    /**
     * List Namespaces
     *
     * @param DescribeNamespacesRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describenamespaces
     */
    public function describeNamespacesAsync(
            DescribeNamespacesRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeNamespacesTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Namespaces
     *
     * @param DescribeNamespacesRequest $request
     * @return DescribeNamespacesResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describenamespaces
     */
    public function describeNamespaces (
            DescribeNamespacesRequest $request
    ): DescribeNamespacesResult {
        return $this->describeNamespacesAsync(
            $request
        )->wait();
    }

    /**
     * Create Namespace
     *
     * @param CreateNamespaceRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#createnamespace
     */
    public function createNamespaceAsync(
            CreateNamespaceRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CreateNamespaceTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Create Namespace
     *
     * @param CreateNamespaceRequest $request
     * @return CreateNamespaceResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#createnamespace
     */
    public function createNamespace (
            CreateNamespaceRequest $request
    ): CreateNamespaceResult {
        return $this->createNamespaceAsync(
            $request
        )->wait();
    }

    /**
     * Get Namespace Status
     *
     * @param GetNamespaceStatusRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getnamespacestatus
     */
    public function getNamespaceStatusAsync(
            GetNamespaceStatusRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetNamespaceStatusTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Namespace Status
     *
     * @param GetNamespaceStatusRequest $request
     * @return GetNamespaceStatusResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getnamespacestatus
     */
    public function getNamespaceStatus (
            GetNamespaceStatusRequest $request
    ): GetNamespaceStatusResult {
        return $this->getNamespaceStatusAsync(
            $request
        )->wait();
    }

    /**
     * Get Namespace
     *
     * @param GetNamespaceRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getnamespace
     */
    public function getNamespaceAsync(
            GetNamespaceRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetNamespaceTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Namespace
     *
     * @param GetNamespaceRequest $request
     * @return GetNamespaceResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getnamespace
     */
    public function getNamespace (
            GetNamespaceRequest $request
    ): GetNamespaceResult {
        return $this->getNamespaceAsync(
            $request
        )->wait();
    }

    /**
     * Update Namespace
     *
     * @param UpdateNamespaceRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#updatenamespace
     */
    public function updateNamespaceAsync(
            UpdateNamespaceRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateNamespaceTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update Namespace
     *
     * @param UpdateNamespaceRequest $request
     * @return UpdateNamespaceResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#updatenamespace
     */
    public function updateNamespace (
            UpdateNamespaceRequest $request
    ): UpdateNamespaceResult {
        return $this->updateNamespaceAsync(
            $request
        )->wait();
    }

    /**
     * Delete Namespace
     *
     * @param DeleteNamespaceRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#deletenamespace
     */
    public function deleteNamespaceAsync(
            DeleteNamespaceRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DeleteNamespaceTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Delete Namespace
     *
     * @param DeleteNamespaceRequest $request
     * @return DeleteNamespaceResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#deletenamespace
     */
    public function deleteNamespace (
            DeleteNamespaceRequest $request
    ): DeleteNamespaceResult {
        return $this->deleteNamespaceAsync(
            $request
        )->wait();
    }

    /**
     * Get Microservice Version
     *
     * @param GetServiceVersionRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getserviceversion
     */
    public function getServiceVersionAsync(
            GetServiceVersionRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetServiceVersionTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Microservice Version
     *
     * @param GetServiceVersionRequest $request
     * @return GetServiceVersionResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getserviceversion
     */
    public function getServiceVersion (
            GetServiceVersionRequest $request
    ): GetServiceVersionResult {
        return $this->getServiceVersionAsync(
            $request
        )->wait();
    }

    /**
     * Dump data associated with the specified user ID
     *
     * @param DumpUserDataByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#dumpuserdatabyuserid
     */
    public function dumpUserDataByUserIdAsync(
            DumpUserDataByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DumpUserDataByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Dump data associated with the specified user ID
     *
     * @param DumpUserDataByUserIdRequest $request
     * @return DumpUserDataByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#dumpuserdatabyuserid
     */
    public function dumpUserDataByUserId (
            DumpUserDataByUserIdRequest $request
    ): DumpUserDataByUserIdResult {
        return $this->dumpUserDataByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Check if the dump of the data associated with the specified user ID is complete
     *
     * @param CheckDumpUserDataByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#checkdumpuserdatabyuserid
     */
    public function checkDumpUserDataByUserIdAsync(
            CheckDumpUserDataByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CheckDumpUserDataByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Check if the dump of the data associated with the specified user ID is complete
     *
     * @param CheckDumpUserDataByUserIdRequest $request
     * @return CheckDumpUserDataByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#checkdumpuserdatabyuserid
     */
    public function checkDumpUserDataByUserId (
            CheckDumpUserDataByUserIdRequest $request
    ): CheckDumpUserDataByUserIdResult {
        return $this->checkDumpUserDataByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Clean User Data by User ID
     *
     * @param CleanUserDataByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#cleanuserdatabyuserid
     */
    public function cleanUserDataByUserIdAsync(
            CleanUserDataByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CleanUserDataByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Clean User Data by User ID
     *
     * @param CleanUserDataByUserIdRequest $request
     * @return CleanUserDataByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#cleanuserdatabyuserid
     */
    public function cleanUserDataByUserId (
            CleanUserDataByUserIdRequest $request
    ): CleanUserDataByUserIdResult {
        return $this->cleanUserDataByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Check if the clean of the data associated with the specified user ID is complete
     *
     * @param CheckCleanUserDataByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#checkcleanuserdatabyuserid
     */
    public function checkCleanUserDataByUserIdAsync(
            CheckCleanUserDataByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CheckCleanUserDataByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Check if the clean of the data associated with the specified user ID is complete
     *
     * @param CheckCleanUserDataByUserIdRequest $request
     * @return CheckCleanUserDataByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#checkcleanuserdatabyuserid
     */
    public function checkCleanUserDataByUserId (
            CheckCleanUserDataByUserIdRequest $request
    ): CheckCleanUserDataByUserIdResult {
        return $this->checkCleanUserDataByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Prepare User Data Import by User ID
     *
     * @param PrepareImportUserDataByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#prepareimportuserdatabyuserid
     */
    public function prepareImportUserDataByUserIdAsync(
            PrepareImportUserDataByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new PrepareImportUserDataByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Prepare User Data Import by User ID
     *
     * @param PrepareImportUserDataByUserIdRequest $request
     * @return PrepareImportUserDataByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#prepareimportuserdatabyuserid
     */
    public function prepareImportUserDataByUserId (
            PrepareImportUserDataByUserIdRequest $request
    ): PrepareImportUserDataByUserIdResult {
        return $this->prepareImportUserDataByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Execute import of data associated with the specified user ID
     *
     * @param ImportUserDataByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#importuserdatabyuserid
     */
    public function importUserDataByUserIdAsync(
            ImportUserDataByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new ImportUserDataByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute import of data associated with the specified user ID
     *
     * @param ImportUserDataByUserIdRequest $request
     * @return ImportUserDataByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#importuserdatabyuserid
     */
    public function importUserDataByUserId (
            ImportUserDataByUserIdRequest $request
    ): ImportUserDataByUserIdResult {
        return $this->importUserDataByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Check if the import of the data associated with the specified user ID is complete
     *
     * @param CheckImportUserDataByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#checkimportuserdatabyuserid
     */
    public function checkImportUserDataByUserIdAsync(
            CheckImportUserDataByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CheckImportUserDataByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Check if the import of the data associated with the specified user ID is complete
     *
     * @param CheckImportUserDataByUserIdRequest $request
     * @return CheckImportUserDataByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#checkimportuserdatabyuserid
     */
    public function checkImportUserDataByUserId (
            CheckImportUserDataByUserIdRequest $request
    ): CheckImportUserDataByUserIdResult {
        return $this->checkImportUserDataByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * List wallets
     *
     * @param DescribeWalletsRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describewallets
     */
    public function describeWalletsAsync(
            DescribeWalletsRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeWalletsTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List wallets
     *
     * @param DescribeWalletsRequest $request
     * @return DescribeWalletsResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describewallets
     */
    public function describeWallets (
            DescribeWalletsRequest $request
    ): DescribeWalletsResult {
        return $this->describeWalletsAsync(
            $request
        )->wait();
    }

    /**
     * List wallets by User ID
     *
     * @param DescribeWalletsByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describewalletsbyuserid
     */
    public function describeWalletsByUserIdAsync(
            DescribeWalletsByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeWalletsByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List wallets by User ID
     *
     * @param DescribeWalletsByUserIdRequest $request
     * @return DescribeWalletsByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describewalletsbyuserid
     */
    public function describeWalletsByUserId (
            DescribeWalletsByUserIdRequest $request
    ): DescribeWalletsByUserIdResult {
        return $this->describeWalletsByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Get Wallet
     *
     * @param GetWalletRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getwallet
     */
    public function getWalletAsync(
            GetWalletRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetWalletTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Wallet
     *
     * @param GetWalletRequest $request
     * @return GetWalletResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getwallet
     */
    public function getWallet (
            GetWalletRequest $request
    ): GetWalletResult {
        return $this->getWalletAsync(
            $request
        )->wait();
    }

    /**
     * Get Wallet by User ID
     *
     * @param GetWalletByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getwalletbyuserid
     */
    public function getWalletByUserIdAsync(
            GetWalletByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetWalletByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Wallet by User ID
     *
     * @param GetWalletByUserIdRequest $request
     * @return GetWalletByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getwalletbyuserid
     */
    public function getWalletByUserId (
            GetWalletByUserIdRequest $request
    ): GetWalletByUserIdResult {
        return $this->getWalletByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Deposit balance to Wallet by User ID
     *
     * @param DepositByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#depositbyuserid
     */
    public function depositByUserIdAsync(
            DepositByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DepositByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Deposit balance to Wallet by User ID
     *
     * @param DepositByUserIdRequest $request
     * @return DepositByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#depositbyuserid
     */
    public function depositByUserId (
            DepositByUserIdRequest $request
    ): DepositByUserIdResult {
        return $this->depositByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Withdraw balance from wallet
     *
     * @param WithdrawRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#withdraw
     */
    public function withdrawAsync(
            WithdrawRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new WithdrawTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Withdraw balance from wallet
     *
     * @param WithdrawRequest $request
     * @return WithdrawResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#withdraw
     */
    public function withdraw (
            WithdrawRequest $request
    ): WithdrawResult {
        return $this->withdrawAsync(
            $request
        )->wait();
    }

    /**
     * Withdraw balance from Wallet by User ID
     *
     * @param WithdrawByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#withdrawbyuserid
     */
    public function withdrawByUserIdAsync(
            WithdrawByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new WithdrawByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Withdraw balance from Wallet by User ID
     *
     * @param WithdrawByUserIdRequest $request
     * @return WithdrawByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#withdrawbyuserid
     */
    public function withdrawByUserId (
            WithdrawByUserIdRequest $request
    ): WithdrawByUserIdResult {
        return $this->withdrawByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Execute balance addition to wallet as an acquire action within a distributed transaction
     *
     * @param DepositByStampSheetRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/stamp_sheet/#gs2money2depositbyuserid
     */
    public function depositByStampSheetAsync(
            DepositByStampSheetRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DepositByStampSheetTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute balance addition to wallet as an acquire action within a distributed transaction
     *
     * @param DepositByStampSheetRequest $request
     * @return DepositByStampSheetResult
     * @see https://docs.gs2.io/api_reference/money2/stamp_sheet/#gs2money2depositbyuserid
     */
    public function depositByStampSheet (
            DepositByStampSheetRequest $request
    ): DepositByStampSheetResult {
        return $this->depositByStampSheetAsync(
            $request
        )->wait();
    }

    /**
     * Execute withdrawal of balance from wallet as a consume action within a distributed transaction
     *
     * @param WithdrawByStampTaskRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/stamp_sheet/#gs2money2withdrawbyuserid
     */
    public function withdrawByStampTaskAsync(
            WithdrawByStampTaskRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new WithdrawByStampTaskTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute withdrawal of balance from wallet as a consume action within a distributed transaction
     *
     * @param WithdrawByStampTaskRequest $request
     * @return WithdrawByStampTaskResult
     * @see https://docs.gs2.io/api_reference/money2/stamp_sheet/#gs2money2withdrawbyuserid
     */
    public function withdrawByStampTask (
            WithdrawByStampTaskRequest $request
    ): WithdrawByStampTaskResult {
        return $this->withdrawByStampTaskAsync(
            $request
        )->wait();
    }

    /**
     * List Events
     *
     * @param DescribeEventsByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describeeventsbyuserid
     */
    public function describeEventsByUserIdAsync(
            DescribeEventsByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeEventsByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Events
     *
     * @param DescribeEventsByUserIdRequest $request
     * @return DescribeEventsByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describeeventsbyuserid
     */
    public function describeEventsByUserId (
            DescribeEventsByUserIdRequest $request
    ): DescribeEventsByUserIdResult {
        return $this->describeEventsByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Get Event by specifying transaction ID
     *
     * @param GetEventByTransactionIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#geteventbytransactionid
     */
    public function getEventByTransactionIdAsync(
            GetEventByTransactionIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetEventByTransactionIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Event by specifying transaction ID
     *
     * @param GetEventByTransactionIdRequest $request
     * @return GetEventByTransactionIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#geteventbytransactionid
     */
    public function getEventByTransactionId (
            GetEventByTransactionIdRequest $request
    ): GetEventByTransactionIdResult {
        return $this->getEventByTransactionIdAsync(
            $request
        )->wait();
    }

    /**
     * Record receipt
     *
     * @param VerifyReceiptRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#verifyreceipt
     */
    public function verifyReceiptAsync(
            VerifyReceiptRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new VerifyReceiptTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Record receipt
     *
     * @param VerifyReceiptRequest $request
     * @return VerifyReceiptResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#verifyreceipt
     */
    public function verifyReceipt (
            VerifyReceiptRequest $request
    ): VerifyReceiptResult {
        return $this->verifyReceiptAsync(
            $request
        )->wait();
    }

    /**
     * Mark a receipt as used by User ID
     *
     * @param VerifyReceiptByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#verifyreceiptbyuserid
     */
    public function verifyReceiptByUserIdAsync(
            VerifyReceiptByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new VerifyReceiptByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Mark a receipt as used by User ID
     *
     * @param VerifyReceiptByUserIdRequest $request
     * @return VerifyReceiptByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#verifyreceiptbyuserid
     */
    public function verifyReceiptByUserId (
            VerifyReceiptByUserIdRequest $request
    ): VerifyReceiptByUserIdResult {
        return $this->verifyReceiptByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Execute receipt verification as a consume action within a distributed transaction
     *
     * @param VerifyReceiptByStampTaskRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/stamp_sheet/#gs2money2verifyreceiptbyuserid
     */
    public function verifyReceiptByStampTaskAsync(
            VerifyReceiptByStampTaskRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new VerifyReceiptByStampTaskTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute receipt verification as a consume action within a distributed transaction
     *
     * @param VerifyReceiptByStampTaskRequest $request
     * @return VerifyReceiptByStampTaskResult
     * @see https://docs.gs2.io/api_reference/money2/stamp_sheet/#gs2money2verifyreceiptbyuserid
     */
    public function verifyReceiptByStampTask (
            VerifyReceiptByStampTaskRequest $request
    ): VerifyReceiptByStampTaskResult {
        return $this->verifyReceiptByStampTaskAsync(
            $request
        )->wait();
    }

    /**
     * List Store Subscription Statuses
     *
     * @param DescribeSubscriptionStatusesRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describesubscriptionstatuses
     */
    public function describeSubscriptionStatusesAsync(
            DescribeSubscriptionStatusesRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeSubscriptionStatusesTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Store Subscription Statuses
     *
     * @param DescribeSubscriptionStatusesRequest $request
     * @return DescribeSubscriptionStatusesResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describesubscriptionstatuses
     */
    public function describeSubscriptionStatuses (
            DescribeSubscriptionStatusesRequest $request
    ): DescribeSubscriptionStatusesResult {
        return $this->describeSubscriptionStatusesAsync(
            $request
        )->wait();
    }

    /**
     * List Store Subscription Statuses by User ID
     *
     * @param DescribeSubscriptionStatusesByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describesubscriptionstatusesbyuserid
     */
    public function describeSubscriptionStatusesByUserIdAsync(
            DescribeSubscriptionStatusesByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeSubscriptionStatusesByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Store Subscription Statuses by User ID
     *
     * @param DescribeSubscriptionStatusesByUserIdRequest $request
     * @return DescribeSubscriptionStatusesByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describesubscriptionstatusesbyuserid
     */
    public function describeSubscriptionStatusesByUserId (
            DescribeSubscriptionStatusesByUserIdRequest $request
    ): DescribeSubscriptionStatusesByUserIdResult {
        return $this->describeSubscriptionStatusesByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Get subscription status
     *
     * @param GetSubscriptionStatusRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getsubscriptionstatus
     */
    public function getSubscriptionStatusAsync(
            GetSubscriptionStatusRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetSubscriptionStatusTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get subscription status
     *
     * @param GetSubscriptionStatusRequest $request
     * @return GetSubscriptionStatusResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getsubscriptionstatus
     */
    public function getSubscriptionStatus (
            GetSubscriptionStatusRequest $request
    ): GetSubscriptionStatusResult {
        return $this->getSubscriptionStatusAsync(
            $request
        )->wait();
    }

    /**
     * Get subscription status by User ID
     *
     * @param GetSubscriptionStatusByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getsubscriptionstatusbyuserid
     */
    public function getSubscriptionStatusByUserIdAsync(
            GetSubscriptionStatusByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetSubscriptionStatusByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get subscription status by User ID
     *
     * @param GetSubscriptionStatusByUserIdRequest $request
     * @return GetSubscriptionStatusByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getsubscriptionstatusbyuserid
     */
    public function getSubscriptionStatusByUserId (
            GetSubscriptionStatusByUserIdRequest $request
    ): GetSubscriptionStatusByUserIdResult {
        return $this->getSubscriptionStatusByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Allocate subscription status from receipt
     *
     * @param AllocateSubscriptionStatusRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#allocatesubscriptionstatus
     */
    public function allocateSubscriptionStatusAsync(
            AllocateSubscriptionStatusRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new AllocateSubscriptionStatusTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Allocate subscription status from receipt
     *
     * @param AllocateSubscriptionStatusRequest $request
     * @return AllocateSubscriptionStatusResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#allocatesubscriptionstatus
     */
    public function allocateSubscriptionStatus (
            AllocateSubscriptionStatusRequest $request
    ): AllocateSubscriptionStatusResult {
        return $this->allocateSubscriptionStatusAsync(
            $request
        )->wait();
    }

    /**
     * Allocate subscription status by User ID from receipt
     *
     * @param AllocateSubscriptionStatusByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#allocatesubscriptionstatusbyuserid
     */
    public function allocateSubscriptionStatusByUserIdAsync(
            AllocateSubscriptionStatusByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new AllocateSubscriptionStatusByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Allocate subscription status by User ID from receipt
     *
     * @param AllocateSubscriptionStatusByUserIdRequest $request
     * @return AllocateSubscriptionStatusByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#allocatesubscriptionstatusbyuserid
     */
    public function allocateSubscriptionStatusByUserId (
            AllocateSubscriptionStatusByUserIdRequest $request
    ): AllocateSubscriptionStatusByUserIdResult {
        return $this->allocateSubscriptionStatusByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Takeover the subscription status of a subscription that is already assigned to another user
     *
     * @param TakeoverSubscriptionStatusRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#takeoversubscriptionstatus
     */
    public function takeoverSubscriptionStatusAsync(
            TakeoverSubscriptionStatusRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new TakeoverSubscriptionStatusTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Takeover the subscription status of a subscription that is already assigned to another user
     *
     * @param TakeoverSubscriptionStatusRequest $request
     * @return TakeoverSubscriptionStatusResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#takeoversubscriptionstatus
     */
    public function takeoverSubscriptionStatus (
            TakeoverSubscriptionStatusRequest $request
    ): TakeoverSubscriptionStatusResult {
        return $this->takeoverSubscriptionStatusAsync(
            $request
        )->wait();
    }

    /**
     * Takeover the subscription status of a subscription that is already assigned to another user by User ID
     *
     * @param TakeoverSubscriptionStatusByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#takeoversubscriptionstatusbyuserid
     */
    public function takeoverSubscriptionStatusByUserIdAsync(
            TakeoverSubscriptionStatusByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new TakeoverSubscriptionStatusByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Takeover the subscription status of a subscription that is already assigned to another user by User ID
     *
     * @param TakeoverSubscriptionStatusByUserIdRequest $request
     * @return TakeoverSubscriptionStatusByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#takeoversubscriptionstatusbyuserid
     */
    public function takeoverSubscriptionStatusByUserId (
            TakeoverSubscriptionStatusByUserIdRequest $request
    ): TakeoverSubscriptionStatusByUserIdResult {
        return $this->takeoverSubscriptionStatusByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * List store refund history by User ID
     *
     * @param DescribeRefundHistoriesByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describerefundhistoriesbyuserid
     */
    public function describeRefundHistoriesByUserIdAsync(
            DescribeRefundHistoriesByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeRefundHistoriesByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List store refund history by User ID
     *
     * @param DescribeRefundHistoriesByUserIdRequest $request
     * @return DescribeRefundHistoriesByUserIdResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describerefundhistoriesbyuserid
     */
    public function describeRefundHistoriesByUserId (
            DescribeRefundHistoriesByUserIdRequest $request
    ): DescribeRefundHistoriesByUserIdResult {
        return $this->describeRefundHistoriesByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * List store refund history by year and month
     *
     * @param DescribeRefundHistoriesByDateRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describerefundhistoriesbydate
     */
    public function describeRefundHistoriesByDateAsync(
            DescribeRefundHistoriesByDateRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeRefundHistoriesByDateTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List store refund history by year and month
     *
     * @param DescribeRefundHistoriesByDateRequest $request
     * @return DescribeRefundHistoriesByDateResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describerefundhistoriesbydate
     */
    public function describeRefundHistoriesByDate (
            DescribeRefundHistoriesByDateRequest $request
    ): DescribeRefundHistoriesByDateResult {
        return $this->describeRefundHistoriesByDateAsync(
            $request
        )->wait();
    }

    /**
     * Get refund history by specifying a transaction ID
     *
     * @param GetRefundHistoryRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getrefundhistory
     */
    public function getRefundHistoryAsync(
            GetRefundHistoryRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetRefundHistoryTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get refund history by specifying a transaction ID
     *
     * @param GetRefundHistoryRequest $request
     * @return GetRefundHistoryResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getrefundhistory
     */
    public function getRefundHistory (
            GetRefundHistoryRequest $request
    ): GetRefundHistoryResult {
        return $this->getRefundHistoryAsync(
            $request
        )->wait();
    }

    /**
     * List Store Content Model
     *
     * @param DescribeStoreContentModelsRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describestorecontentmodels
     */
    public function describeStoreContentModelsAsync(
            DescribeStoreContentModelsRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeStoreContentModelsTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Store Content Model
     *
     * @param DescribeStoreContentModelsRequest $request
     * @return DescribeStoreContentModelsResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describestorecontentmodels
     */
    public function describeStoreContentModels (
            DescribeStoreContentModelsRequest $request
    ): DescribeStoreContentModelsResult {
        return $this->describeStoreContentModelsAsync(
            $request
        )->wait();
    }

    /**
     * Get Store Content Model
     *
     * @param GetStoreContentModelRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getstorecontentmodel
     */
    public function getStoreContentModelAsync(
            GetStoreContentModelRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetStoreContentModelTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Store Content Model
     *
     * @param GetStoreContentModelRequest $request
     * @return GetStoreContentModelResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getstorecontentmodel
     */
    public function getStoreContentModel (
            GetStoreContentModelRequest $request
    ): GetStoreContentModelResult {
        return $this->getStoreContentModelAsync(
            $request
        )->wait();
    }

    /**
     * List Store Content Model Masters
     *
     * @param DescribeStoreContentModelMastersRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describestorecontentmodelmasters
     */
    public function describeStoreContentModelMastersAsync(
            DescribeStoreContentModelMastersRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeStoreContentModelMastersTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Store Content Model Masters
     *
     * @param DescribeStoreContentModelMastersRequest $request
     * @return DescribeStoreContentModelMastersResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describestorecontentmodelmasters
     */
    public function describeStoreContentModelMasters (
            DescribeStoreContentModelMastersRequest $request
    ): DescribeStoreContentModelMastersResult {
        return $this->describeStoreContentModelMastersAsync(
            $request
        )->wait();
    }

    /**
     * Create store content master
     *
     * @param CreateStoreContentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#createstorecontentmodelmaster
     */
    public function createStoreContentModelMasterAsync(
            CreateStoreContentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CreateStoreContentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Create store content master
     *
     * @param CreateStoreContentModelMasterRequest $request
     * @return CreateStoreContentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#createstorecontentmodelmaster
     */
    public function createStoreContentModelMaster (
            CreateStoreContentModelMasterRequest $request
    ): CreateStoreContentModelMasterResult {
        return $this->createStoreContentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Get Store Content Master
     *
     * @param GetStoreContentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getstorecontentmodelmaster
     */
    public function getStoreContentModelMasterAsync(
            GetStoreContentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetStoreContentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Store Content Master
     *
     * @param GetStoreContentModelMasterRequest $request
     * @return GetStoreContentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getstorecontentmodelmaster
     */
    public function getStoreContentModelMaster (
            GetStoreContentModelMasterRequest $request
    ): GetStoreContentModelMasterResult {
        return $this->getStoreContentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update Store Content Master
     *
     * @param UpdateStoreContentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#updatestorecontentmodelmaster
     */
    public function updateStoreContentModelMasterAsync(
            UpdateStoreContentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateStoreContentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update Store Content Master
     *
     * @param UpdateStoreContentModelMasterRequest $request
     * @return UpdateStoreContentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#updatestorecontentmodelmaster
     */
    public function updateStoreContentModelMaster (
            UpdateStoreContentModelMasterRequest $request
    ): UpdateStoreContentModelMasterResult {
        return $this->updateStoreContentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Delete Store Content Master
     *
     * @param DeleteStoreContentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#deletestorecontentmodelmaster
     */
    public function deleteStoreContentModelMasterAsync(
            DeleteStoreContentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DeleteStoreContentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Delete Store Content Master
     *
     * @param DeleteStoreContentModelMasterRequest $request
     * @return DeleteStoreContentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#deletestorecontentmodelmaster
     */
    public function deleteStoreContentModelMaster (
            DeleteStoreContentModelMasterRequest $request
    ): DeleteStoreContentModelMasterResult {
        return $this->deleteStoreContentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * List Store Subscription Content Models
     *
     * @param DescribeStoreSubscriptionContentModelsRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describestoresubscriptioncontentmodels
     */
    public function describeStoreSubscriptionContentModelsAsync(
            DescribeStoreSubscriptionContentModelsRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeStoreSubscriptionContentModelsTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Store Subscription Content Models
     *
     * @param DescribeStoreSubscriptionContentModelsRequest $request
     * @return DescribeStoreSubscriptionContentModelsResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describestoresubscriptioncontentmodels
     */
    public function describeStoreSubscriptionContentModels (
            DescribeStoreSubscriptionContentModelsRequest $request
    ): DescribeStoreSubscriptionContentModelsResult {
        return $this->describeStoreSubscriptionContentModelsAsync(
            $request
        )->wait();
    }

    /**
     * Get Store Subscription Content Model
     *
     * @param GetStoreSubscriptionContentModelRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getstoresubscriptioncontentmodel
     */
    public function getStoreSubscriptionContentModelAsync(
            GetStoreSubscriptionContentModelRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetStoreSubscriptionContentModelTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Store Subscription Content Model
     *
     * @param GetStoreSubscriptionContentModelRequest $request
     * @return GetStoreSubscriptionContentModelResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getstoresubscriptioncontentmodel
     */
    public function getStoreSubscriptionContentModel (
            GetStoreSubscriptionContentModelRequest $request
    ): GetStoreSubscriptionContentModelResult {
        return $this->getStoreSubscriptionContentModelAsync(
            $request
        )->wait();
    }

    /**
     * List Store Subscription Content Model Masters
     *
     * @param DescribeStoreSubscriptionContentModelMastersRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describestoresubscriptioncontentmodelmasters
     */
    public function describeStoreSubscriptionContentModelMastersAsync(
            DescribeStoreSubscriptionContentModelMastersRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeStoreSubscriptionContentModelMastersTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Store Subscription Content Model Masters
     *
     * @param DescribeStoreSubscriptionContentModelMastersRequest $request
     * @return DescribeStoreSubscriptionContentModelMastersResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describestoresubscriptioncontentmodelmasters
     */
    public function describeStoreSubscriptionContentModelMasters (
            DescribeStoreSubscriptionContentModelMastersRequest $request
    ): DescribeStoreSubscriptionContentModelMastersResult {
        return $this->describeStoreSubscriptionContentModelMastersAsync(
            $request
        )->wait();
    }

    /**
     * Create Store Subscription Content Model Master
     *
     * @param CreateStoreSubscriptionContentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#createstoresubscriptioncontentmodelmaster
     */
    public function createStoreSubscriptionContentModelMasterAsync(
            CreateStoreSubscriptionContentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CreateStoreSubscriptionContentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Create Store Subscription Content Model Master
     *
     * @param CreateStoreSubscriptionContentModelMasterRequest $request
     * @return CreateStoreSubscriptionContentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#createstoresubscriptioncontentmodelmaster
     */
    public function createStoreSubscriptionContentModelMaster (
            CreateStoreSubscriptionContentModelMasterRequest $request
    ): CreateStoreSubscriptionContentModelMasterResult {
        return $this->createStoreSubscriptionContentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Get Store Subscription Content Model Master
     *
     * @param GetStoreSubscriptionContentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getstoresubscriptioncontentmodelmaster
     */
    public function getStoreSubscriptionContentModelMasterAsync(
            GetStoreSubscriptionContentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetStoreSubscriptionContentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Store Subscription Content Model Master
     *
     * @param GetStoreSubscriptionContentModelMasterRequest $request
     * @return GetStoreSubscriptionContentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getstoresubscriptioncontentmodelmaster
     */
    public function getStoreSubscriptionContentModelMaster (
            GetStoreSubscriptionContentModelMasterRequest $request
    ): GetStoreSubscriptionContentModelMasterResult {
        return $this->getStoreSubscriptionContentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update Store Subscription Content Model Master
     *
     * @param UpdateStoreSubscriptionContentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#updatestoresubscriptioncontentmodelmaster
     */
    public function updateStoreSubscriptionContentModelMasterAsync(
            UpdateStoreSubscriptionContentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateStoreSubscriptionContentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update Store Subscription Content Model Master
     *
     * @param UpdateStoreSubscriptionContentModelMasterRequest $request
     * @return UpdateStoreSubscriptionContentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#updatestoresubscriptioncontentmodelmaster
     */
    public function updateStoreSubscriptionContentModelMaster (
            UpdateStoreSubscriptionContentModelMasterRequest $request
    ): UpdateStoreSubscriptionContentModelMasterResult {
        return $this->updateStoreSubscriptionContentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Delete Store Subscription Content Model Master
     *
     * @param DeleteStoreSubscriptionContentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#deletestoresubscriptioncontentmodelmaster
     */
    public function deleteStoreSubscriptionContentModelMasterAsync(
            DeleteStoreSubscriptionContentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DeleteStoreSubscriptionContentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Delete Store Subscription Content Model Master
     *
     * @param DeleteStoreSubscriptionContentModelMasterRequest $request
     * @return DeleteStoreSubscriptionContentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#deletestoresubscriptioncontentmodelmaster
     */
    public function deleteStoreSubscriptionContentModelMaster (
            DeleteStoreSubscriptionContentModelMasterRequest $request
    ): DeleteStoreSubscriptionContentModelMasterResult {
        return $this->deleteStoreSubscriptionContentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Export Model Master in a master data format that can be activated
     *
     * @param ExportMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#exportmaster
     */
    public function exportMasterAsync(
            ExportMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new ExportMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Export Model Master in a master data format that can be activated
     *
     * @param ExportMasterRequest $request
     * @return ExportMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#exportmaster
     */
    public function exportMaster (
            ExportMasterRequest $request
    ): ExportMasterResult {
        return $this->exportMasterAsync(
            $request
        )->wait();
    }

    /**
     * Get currently active Models master data
     *
     * @param GetCurrentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getcurrentmodelmaster
     */
    public function getCurrentModelMasterAsync(
            GetCurrentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetCurrentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get currently active Models master data
     *
     * @param GetCurrentModelMasterRequest $request
     * @return GetCurrentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getcurrentmodelmaster
     */
    public function getCurrentModelMaster (
            GetCurrentModelMasterRequest $request
    ): GetCurrentModelMasterResult {
        return $this->getCurrentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update currently active Models master data (3-phase version)
     *
     * @param PreUpdateCurrentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#preupdatecurrentmodelmaster
     */
    public function preUpdateCurrentModelMasterAsync(
            PreUpdateCurrentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new PreUpdateCurrentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update currently active Models master data (3-phase version)
     *
     * @param PreUpdateCurrentModelMasterRequest $request
     * @return PreUpdateCurrentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#preupdatecurrentmodelmaster
     */
    public function preUpdateCurrentModelMaster (
            PreUpdateCurrentModelMasterRequest $request
    ): PreUpdateCurrentModelMasterResult {
        return $this->preUpdateCurrentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update currently active Models master data
     *
     * @param UpdateCurrentModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#updatecurrentmodelmaster
     */
    public function updateCurrentModelMasterAsync(
            UpdateCurrentModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateCurrentModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update currently active Models master data
     *
     * @param UpdateCurrentModelMasterRequest $request
     * @return UpdateCurrentModelMasterResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#updatecurrentmodelmaster
     */
    public function updateCurrentModelMaster (
            UpdateCurrentModelMasterRequest $request
    ): UpdateCurrentModelMasterResult {
        return $this->updateCurrentModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update currently active Models master data from GitHub
     *
     * @param UpdateCurrentModelMasterFromGitHubRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#updatecurrentmodelmasterfromgithub
     */
    public function updateCurrentModelMasterFromGitHubAsync(
            UpdateCurrentModelMasterFromGitHubRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateCurrentModelMasterFromGitHubTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update currently active Models master data from GitHub
     *
     * @param UpdateCurrentModelMasterFromGitHubRequest $request
     * @return UpdateCurrentModelMasterFromGitHubResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#updatecurrentmodelmasterfromgithub
     */
    public function updateCurrentModelMasterFromGitHub (
            UpdateCurrentModelMasterFromGitHubRequest $request
    ): UpdateCurrentModelMasterFromGitHubResult {
        return $this->updateCurrentModelMasterFromGitHubAsync(
            $request
        )->wait();
    }

    /**
     * List daily transaction histories by specifying currency
     *
     * @param DescribeDailyTransactionHistoriesByCurrencyRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describedailytransactionhistoriesbycurrency
     */
    public function describeDailyTransactionHistoriesByCurrencyAsync(
            DescribeDailyTransactionHistoriesByCurrencyRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeDailyTransactionHistoriesByCurrencyTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List daily transaction histories by specifying currency
     *
     * @param DescribeDailyTransactionHistoriesByCurrencyRequest $request
     * @return DescribeDailyTransactionHistoriesByCurrencyResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describedailytransactionhistoriesbycurrency
     */
    public function describeDailyTransactionHistoriesByCurrency (
            DescribeDailyTransactionHistoriesByCurrencyRequest $request
    ): DescribeDailyTransactionHistoriesByCurrencyResult {
        return $this->describeDailyTransactionHistoriesByCurrencyAsync(
            $request
        )->wait();
    }

    /**
     * List daily transaction histories
     *
     * @param DescribeDailyTransactionHistoriesRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describedailytransactionhistories
     */
    public function describeDailyTransactionHistoriesAsync(
            DescribeDailyTransactionHistoriesRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeDailyTransactionHistoriesTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List daily transaction histories
     *
     * @param DescribeDailyTransactionHistoriesRequest $request
     * @return DescribeDailyTransactionHistoriesResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describedailytransactionhistories
     */
    public function describeDailyTransactionHistories (
            DescribeDailyTransactionHistoriesRequest $request
    ): DescribeDailyTransactionHistoriesResult {
        return $this->describeDailyTransactionHistoriesAsync(
            $request
        )->wait();
    }

    /**
     * Get daily transaction history by specifying date and currency
     *
     * @param GetDailyTransactionHistoryRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getdailytransactionhistory
     */
    public function getDailyTransactionHistoryAsync(
            GetDailyTransactionHistoryRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetDailyTransactionHistoryTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get daily transaction history by specifying date and currency
     *
     * @param GetDailyTransactionHistoryRequest $request
     * @return GetDailyTransactionHistoryResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getdailytransactionhistory
     */
    public function getDailyTransactionHistory (
            GetDailyTransactionHistoryRequest $request
    ): GetDailyTransactionHistoryResult {
        return $this->getDailyTransactionHistoryAsync(
            $request
        )->wait();
    }

    /**
     * List Unused Balances
     *
     * @param DescribeUnusedBalancesRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describeunusedbalances
     */
    public function describeUnusedBalancesAsync(
            DescribeUnusedBalancesRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeUnusedBalancesTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Unused Balances
     *
     * @param DescribeUnusedBalancesRequest $request
     * @return DescribeUnusedBalancesResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#describeunusedbalances
     */
    public function describeUnusedBalances (
            DescribeUnusedBalancesRequest $request
    ): DescribeUnusedBalancesResult {
        return $this->describeUnusedBalancesAsync(
            $request
        )->wait();
    }

    /**
     * Get Unused Balance by specifying a currency
     *
     * @param GetUnusedBalanceRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getunusedbalance
     */
    public function getUnusedBalanceAsync(
            GetUnusedBalanceRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetUnusedBalanceTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Unused Balance by specifying a currency
     *
     * @param GetUnusedBalanceRequest $request
     * @return GetUnusedBalanceResult
     * @see https://docs.gs2.io/api_reference/money2/sdk/#getunusedbalance
     */
    public function getUnusedBalance (
            GetUnusedBalanceRequest $request
    ): GetUnusedBalanceResult {
        return $this->getUnusedBalanceAsync(
            $request
        )->wait();
    }
}