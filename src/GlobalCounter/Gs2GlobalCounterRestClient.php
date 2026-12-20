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

namespace Gs2\GlobalCounter;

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


use Gs2\GlobalCounter\Request\DescribeNamespacesRequest;
use Gs2\GlobalCounter\Result\DescribeNamespacesResult;
use Gs2\GlobalCounter\Request\CreateNamespaceRequest;
use Gs2\GlobalCounter\Result\CreateNamespaceResult;
use Gs2\GlobalCounter\Request\GetNamespaceStatusRequest;
use Gs2\GlobalCounter\Result\GetNamespaceStatusResult;
use Gs2\GlobalCounter\Request\GetNamespaceRequest;
use Gs2\GlobalCounter\Result\GetNamespaceResult;
use Gs2\GlobalCounter\Request\UpdateNamespaceRequest;
use Gs2\GlobalCounter\Result\UpdateNamespaceResult;
use Gs2\GlobalCounter\Request\DeleteNamespaceRequest;
use Gs2\GlobalCounter\Result\DeleteNamespaceResult;
use Gs2\GlobalCounter\Request\GetServiceVersionRequest;
use Gs2\GlobalCounter\Result\GetServiceVersionResult;
use Gs2\GlobalCounter\Request\DumpUserDataByUserIdRequest;
use Gs2\GlobalCounter\Result\DumpUserDataByUserIdResult;
use Gs2\GlobalCounter\Request\CheckDumpUserDataByUserIdRequest;
use Gs2\GlobalCounter\Result\CheckDumpUserDataByUserIdResult;
use Gs2\GlobalCounter\Request\CleanUserDataByUserIdRequest;
use Gs2\GlobalCounter\Result\CleanUserDataByUserIdResult;
use Gs2\GlobalCounter\Request\CheckCleanUserDataByUserIdRequest;
use Gs2\GlobalCounter\Result\CheckCleanUserDataByUserIdResult;
use Gs2\GlobalCounter\Request\PrepareImportUserDataByUserIdRequest;
use Gs2\GlobalCounter\Result\PrepareImportUserDataByUserIdResult;
use Gs2\GlobalCounter\Request\ImportUserDataByUserIdRequest;
use Gs2\GlobalCounter\Result\ImportUserDataByUserIdResult;
use Gs2\GlobalCounter\Request\CheckImportUserDataByUserIdRequest;
use Gs2\GlobalCounter\Result\CheckImportUserDataByUserIdResult;
use Gs2\GlobalCounter\Request\GetCounterRequest;
use Gs2\GlobalCounter\Result\GetCounterResult;
use Gs2\GlobalCounter\Request\GetCountersRequest;
use Gs2\GlobalCounter\Result\GetCountersResult;
use Gs2\GlobalCounter\Request\VerifyCounterValueByUserIdRequest;
use Gs2\GlobalCounter\Result\VerifyCounterValueByUserIdResult;
use Gs2\GlobalCounter\Request\VerifyCounterValueByStampTaskRequest;
use Gs2\GlobalCounter\Result\VerifyCounterValueByStampTaskResult;
use Gs2\GlobalCounter\Request\DescribeContributionsRequest;
use Gs2\GlobalCounter\Result\DescribeContributionsResult;
use Gs2\GlobalCounter\Request\DescribeContributionsByUserIdRequest;
use Gs2\GlobalCounter\Result\DescribeContributionsByUserIdResult;
use Gs2\GlobalCounter\Request\GetContributionRequest;
use Gs2\GlobalCounter\Result\GetContributionResult;
use Gs2\GlobalCounter\Request\GetContributionByUserIdRequest;
use Gs2\GlobalCounter\Result\GetContributionByUserIdResult;
use Gs2\GlobalCounter\Request\IncreaseByUserIdRequest;
use Gs2\GlobalCounter\Result\IncreaseByUserIdResult;
use Gs2\GlobalCounter\Request\CountUpByUserIdRequest;
use Gs2\GlobalCounter\Result\CountUpByUserIdResult;
use Gs2\GlobalCounter\Request\DecreaseByUserIdRequest;
use Gs2\GlobalCounter\Result\DecreaseByUserIdResult;
use Gs2\GlobalCounter\Request\VerifyContributionByUserIdRequest;
use Gs2\GlobalCounter\Result\VerifyContributionByUserIdResult;
use Gs2\GlobalCounter\Request\IncreaseByStampSheetRequest;
use Gs2\GlobalCounter\Result\IncreaseByStampSheetResult;
use Gs2\GlobalCounter\Request\CountUpByStampTaskRequest;
use Gs2\GlobalCounter\Result\CountUpByStampTaskResult;
use Gs2\GlobalCounter\Request\DecreaseByStampTaskRequest;
use Gs2\GlobalCounter\Result\DecreaseByStampTaskResult;
use Gs2\GlobalCounter\Request\VerifyContributionByStampTaskRequest;
use Gs2\GlobalCounter\Result\VerifyContributionByStampTaskResult;
use Gs2\GlobalCounter\Request\DescribeReceivedRewardsRequest;
use Gs2\GlobalCounter\Result\DescribeReceivedRewardsResult;
use Gs2\GlobalCounter\Request\DescribeReceivedRewardsByUserIdRequest;
use Gs2\GlobalCounter\Result\DescribeReceivedRewardsByUserIdResult;
use Gs2\GlobalCounter\Request\GetReceivedRewardRequest;
use Gs2\GlobalCounter\Result\GetReceivedRewardResult;
use Gs2\GlobalCounter\Request\GetReceivedRewardByUserIdRequest;
use Gs2\GlobalCounter\Result\GetReceivedRewardByUserIdResult;
use Gs2\GlobalCounter\Request\ReceiveRewardRequest;
use Gs2\GlobalCounter\Result\ReceiveRewardResult;
use Gs2\GlobalCounter\Request\ReceiveRewardByUserIdRequest;
use Gs2\GlobalCounter\Result\ReceiveRewardByUserIdResult;
use Gs2\GlobalCounter\Request\MarkReceivedByUserIdRequest;
use Gs2\GlobalCounter\Result\MarkReceivedByUserIdResult;
use Gs2\GlobalCounter\Request\MarkReceivedByStampTaskRequest;
use Gs2\GlobalCounter\Result\MarkReceivedByStampTaskResult;
use Gs2\GlobalCounter\Request\DescribeCounterModelMastersRequest;
use Gs2\GlobalCounter\Result\DescribeCounterModelMastersResult;
use Gs2\GlobalCounter\Request\CreateCounterModelMasterRequest;
use Gs2\GlobalCounter\Result\CreateCounterModelMasterResult;
use Gs2\GlobalCounter\Request\GetCounterModelMasterRequest;
use Gs2\GlobalCounter\Result\GetCounterModelMasterResult;
use Gs2\GlobalCounter\Request\UpdateCounterModelMasterRequest;
use Gs2\GlobalCounter\Result\UpdateCounterModelMasterResult;
use Gs2\GlobalCounter\Request\DeleteCounterModelMasterRequest;
use Gs2\GlobalCounter\Result\DeleteCounterModelMasterResult;
use Gs2\GlobalCounter\Request\ExportMasterRequest;
use Gs2\GlobalCounter\Result\ExportMasterResult;
use Gs2\GlobalCounter\Request\GetCurrentCounterMasterRequest;
use Gs2\GlobalCounter\Result\GetCurrentCounterMasterResult;
use Gs2\GlobalCounter\Request\PreUpdateCurrentCounterMasterRequest;
use Gs2\GlobalCounter\Result\PreUpdateCurrentCounterMasterResult;
use Gs2\GlobalCounter\Request\UpdateCurrentCounterMasterRequest;
use Gs2\GlobalCounter\Result\UpdateCurrentCounterMasterResult;
use Gs2\GlobalCounter\Request\UpdateCurrentCounterMasterFromGitHubRequest;
use Gs2\GlobalCounter\Result\UpdateCurrentCounterMasterFromGitHubResult;
use Gs2\GlobalCounter\Request\DescribeCounterModelsRequest;
use Gs2\GlobalCounter\Result\DescribeCounterModelsResult;
use Gs2\GlobalCounter\Request\GetCounterModelRequest;
use Gs2\GlobalCounter\Result\GetCounterModelResult;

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/";

        $json = [];
        if ($this->request->getName() !== null) {
            $json["name"] = $this->request->getName();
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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/status";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getDescription() !== null) {
            $json["description"] = $this->request->getDescription();
        }
        if ($this->request->getTransactionSetting() !== null) {
            $json["transactionSetting"] = $this->request->getTransactionSetting()->toJson();
        }
        if ($this->request->getTransactionSettingV2() !== null) {
            $json["transactionSettingV2"] = $this->request->getTransactionSettingV2()->toJson();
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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/version";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/dump/user/{userId}";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/dump/user/{userId}";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/clean/user/{userId}";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/clean/user/{userId}";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/import/user/{userId}/prepare";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/import/user/{userId}";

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/import/user/{userId}/{uploadToken}";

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

class GetCounterTask extends Gs2RestSessionTask {

    /**
     * @var GetCounterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetCounterTask constructor.
     * @param Gs2RestSession $session
     * @param GetCounterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetCounterRequest $request
    ) {
        parent::__construct(
            $session,
            GetCounterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/counter/{counterName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getTargetId() !== null) {
            $queryStrings["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getSeason() !== null) {
            $queryStrings["season"] = $this->request->getSeason();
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

class GetCountersTask extends Gs2RestSessionTask {

    /**
     * @var GetCountersRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetCountersTask constructor.
     * @param Gs2RestSession $session
     * @param GetCountersRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetCountersRequest $request
    ) {
        parent::__construct(
            $session,
            GetCountersResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/counter/{counterName}/batch";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $json = [];
        if ($this->request->getTargetIds() !== null) {
            $array = [];
            foreach ($this->request->getTargetIds() as $item)
            {
                array_push($array, $item);
            }
            $json["targetIds"] = $array;
        }
        if ($this->request->getSeason() !== null) {
            $json["season"] = $this->request->getSeason();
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

class VerifyCounterValueByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var VerifyCounterValueByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * VerifyCounterValueByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param VerifyCounterValueByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        VerifyCounterValueByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            VerifyCounterValueByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/counter/{counterName}/verify/{verifyType}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);
        $url = str_replace("{verifyType}", $this->request->getVerifyType() === null|| strlen($this->request->getVerifyType()) == 0 ? "null" : $this->request->getVerifyType(), $url);

        $json = [];
        if ($this->request->getTargetId() !== null) {
            $json["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getValue() !== null) {
            $json["value"] = $this->request->getValue();
        }
        if ($this->request->getMultiplyValueSpecifyingQuantity() !== null) {
            $json["multiplyValueSpecifyingQuantity"] = $this->request->getMultiplyValueSpecifyingQuantity();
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

class VerifyCounterValueByStampTaskTask extends Gs2RestSessionTask {

    /**
     * @var VerifyCounterValueByStampTaskRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * VerifyCounterValueByStampTaskTask constructor.
     * @param Gs2RestSession $session
     * @param VerifyCounterValueByStampTaskRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        VerifyCounterValueByStampTaskRequest $request
    ) {
        parent::__construct(
            $session,
            VerifyCounterValueByStampTaskResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/stamp/counter/verify";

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

class DescribeContributionsTask extends Gs2RestSessionTask {

    /**
     * @var DescribeContributionsRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeContributionsTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeContributionsRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeContributionsRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeContributionsResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/contribution";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getCounterName() !== null) {
            $queryStrings["counterName"] = $this->request->getCounterName();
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

class DescribeContributionsByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DescribeContributionsByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeContributionsByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeContributionsByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeContributionsByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeContributionsByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/contribution";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getCounterName() !== null) {
            $queryStrings["counterName"] = $this->request->getCounterName();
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

class GetContributionTask extends Gs2RestSessionTask {

    /**
     * @var GetContributionRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetContributionTask constructor.
     * @param Gs2RestSession $session
     * @param GetContributionRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetContributionRequest $request
    ) {
        parent::__construct(
            $session,
            GetContributionResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/contribution/{counterName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getTargetId() !== null) {
            $queryStrings["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getSeason() !== null) {
            $queryStrings["season"] = $this->request->getSeason();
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

class GetContributionByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var GetContributionByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetContributionByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param GetContributionByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetContributionByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            GetContributionByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/contribution/{counterName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getTargetId() !== null) {
            $queryStrings["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getSeason() !== null) {
            $queryStrings["season"] = $this->request->getSeason();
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

class IncreaseByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var IncreaseByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * IncreaseByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param IncreaseByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        IncreaseByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            IncreaseByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/counter/{counterName}/increase";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $json = [];
        if ($this->request->getTargetId() !== null) {
            $json["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getValue() !== null) {
            $json["value"] = $this->request->getValue();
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

class CountUpByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var CountUpByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CountUpByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param CountUpByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CountUpByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            CountUpByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/counter/{counterName}/countUp";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $json = [];
        if ($this->request->getTargetId() !== null) {
            $json["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getCountUpValue() !== null) {
            $json["countUpValue"] = $this->request->getCountUpValue();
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

class DecreaseByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DecreaseByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DecreaseByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DecreaseByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DecreaseByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DecreaseByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/counter/{counterName}/decrease";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $json = [];
        if ($this->request->getTargetId() !== null) {
            $json["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getValue() !== null) {
            $json["value"] = $this->request->getValue();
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

class VerifyContributionByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var VerifyContributionByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * VerifyContributionByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param VerifyContributionByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        VerifyContributionByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            VerifyContributionByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/contribution/{counterName}/verify/{verifyType}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);
        $url = str_replace("{verifyType}", $this->request->getVerifyType() === null|| strlen($this->request->getVerifyType()) == 0 ? "null" : $this->request->getVerifyType(), $url);

        $json = [];
        if ($this->request->getTargetId() !== null) {
            $json["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getValue() !== null) {
            $json["value"] = $this->request->getValue();
        }
        if ($this->request->getMultiplyValueSpecifyingQuantity() !== null) {
            $json["multiplyValueSpecifyingQuantity"] = $this->request->getMultiplyValueSpecifyingQuantity();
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

class IncreaseByStampSheetTask extends Gs2RestSessionTask {

    /**
     * @var IncreaseByStampSheetRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * IncreaseByStampSheetTask constructor.
     * @param Gs2RestSession $session
     * @param IncreaseByStampSheetRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        IncreaseByStampSheetRequest $request
    ) {
        parent::__construct(
            $session,
            IncreaseByStampSheetResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/stamp/counter/increase";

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

class CountUpByStampTaskTask extends Gs2RestSessionTask {

    /**
     * @var CountUpByStampTaskRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CountUpByStampTaskTask constructor.
     * @param Gs2RestSession $session
     * @param CountUpByStampTaskRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CountUpByStampTaskRequest $request
    ) {
        parent::__construct(
            $session,
            CountUpByStampTaskResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/stamp/counter/countUp";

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

class DecreaseByStampTaskTask extends Gs2RestSessionTask {

    /**
     * @var DecreaseByStampTaskRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DecreaseByStampTaskTask constructor.
     * @param Gs2RestSession $session
     * @param DecreaseByStampTaskRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DecreaseByStampTaskRequest $request
    ) {
        parent::__construct(
            $session,
            DecreaseByStampTaskResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/stamp/counter/decrease";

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

class VerifyContributionByStampTaskTask extends Gs2RestSessionTask {

    /**
     * @var VerifyContributionByStampTaskRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * VerifyContributionByStampTaskTask constructor.
     * @param Gs2RestSession $session
     * @param VerifyContributionByStampTaskRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        VerifyContributionByStampTaskRequest $request
    ) {
        parent::__construct(
            $session,
            VerifyContributionByStampTaskResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/stamp/contribution/verify";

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

class DescribeReceivedRewardsTask extends Gs2RestSessionTask {

    /**
     * @var DescribeReceivedRewardsRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeReceivedRewardsTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeReceivedRewardsRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeReceivedRewardsRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeReceivedRewardsResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/reward/received";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getCounterName() !== null) {
            $queryStrings["counterName"] = $this->request->getCounterName();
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

class DescribeReceivedRewardsByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DescribeReceivedRewardsByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeReceivedRewardsByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeReceivedRewardsByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeReceivedRewardsByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeReceivedRewardsByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/reward/received";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getCounterName() !== null) {
            $queryStrings["counterName"] = $this->request->getCounterName();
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

class GetReceivedRewardTask extends Gs2RestSessionTask {

    /**
     * @var GetReceivedRewardRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetReceivedRewardTask constructor.
     * @param Gs2RestSession $session
     * @param GetReceivedRewardRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetReceivedRewardRequest $request
    ) {
        parent::__construct(
            $session,
            GetReceivedRewardResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/reward/received/{counterName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getTargetId() !== null) {
            $queryStrings["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getSeason() !== null) {
            $queryStrings["season"] = $this->request->getSeason();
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

class GetReceivedRewardByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var GetReceivedRewardByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetReceivedRewardByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param GetReceivedRewardByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetReceivedRewardByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            GetReceivedRewardByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/reward/received/{counterName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $queryStrings = [];
        if ($this->request->getContextStack() !== null) {
            $queryStrings["contextStack"] = $this->request->getContextStack();
        }
        if ($this->request->getTargetId() !== null) {
            $queryStrings["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getSeason() !== null) {
            $queryStrings["season"] = $this->request->getSeason();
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

class ReceiveRewardTask extends Gs2RestSessionTask {

    /**
     * @var ReceiveRewardRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * ReceiveRewardTask constructor.
     * @param Gs2RestSession $session
     * @param ReceiveRewardRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        ReceiveRewardRequest $request
    ) {
        parent::__construct(
            $session,
            ReceiveRewardResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/reward/{counterName}/receive";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $json = [];
        if ($this->request->getTargetId() !== null) {
            $json["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getThreshold() !== null) {
            $json["threshold"] = $this->request->getThreshold();
        }
        if ($this->request->getConfig() !== null) {
            $array = [];
            foreach ($this->request->getConfig() as $item)
            {
                array_push($array, $item->toJson());
            }
            $json["config"] = $array;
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

class ReceiveRewardByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var ReceiveRewardByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * ReceiveRewardByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param ReceiveRewardByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        ReceiveRewardByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            ReceiveRewardByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/reward/{counterName}/receive";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $json = [];
        if ($this->request->getTargetId() !== null) {
            $json["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getThreshold() !== null) {
            $json["threshold"] = $this->request->getThreshold();
        }
        if ($this->request->getConfig() !== null) {
            $array = [];
            foreach ($this->request->getConfig() as $item)
            {
                array_push($array, $item->toJson());
            }
            $json["config"] = $array;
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

class MarkReceivedByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var MarkReceivedByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * MarkReceivedByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param MarkReceivedByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        MarkReceivedByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            MarkReceivedByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/reward/{counterName}/received/mark";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $json = [];
        if ($this->request->getTargetId() !== null) {
            $json["targetId"] = $this->request->getTargetId();
        }
        if ($this->request->getSeason() !== null) {
            $json["season"] = $this->request->getSeason();
        }
        if ($this->request->getThreshold() !== null) {
            $json["threshold"] = $this->request->getThreshold();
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

class MarkReceivedByStampTaskTask extends Gs2RestSessionTask {

    /**
     * @var MarkReceivedByStampTaskRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * MarkReceivedByStampTaskTask constructor.
     * @param Gs2RestSession $session
     * @param MarkReceivedByStampTaskRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        MarkReceivedByStampTaskRequest $request
    ) {
        parent::__construct(
            $session,
            MarkReceivedByStampTaskResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/stamp/reward/received/mark";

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

class DescribeCounterModelMastersTask extends Gs2RestSessionTask {

    /**
     * @var DescribeCounterModelMastersRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeCounterModelMastersTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeCounterModelMastersRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeCounterModelMastersRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeCounterModelMastersResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model";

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

class CreateCounterModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var CreateCounterModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CreateCounterModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param CreateCounterModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CreateCounterModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            CreateCounterModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model";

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
        if ($this->request->getPerUserLimit() !== null) {
            $json["perUserLimit"] = $this->request->getPerUserLimit();
        }
        if ($this->request->getScheduleEventId() !== null) {
            $json["scheduleEventId"] = $this->request->getScheduleEventId();
        }
        if ($this->request->getMinimumShardCount() !== null) {
            $json["minimumShardCount"] = $this->request->getMinimumShardCount();
        }
        if ($this->request->getRewards() !== null) {
            $array = [];
            foreach ($this->request->getRewards() as $item)
            {
                array_push($array, $item->toJson());
            }
            $json["rewards"] = $array;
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

class GetCounterModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var GetCounterModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetCounterModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param GetCounterModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetCounterModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            GetCounterModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/{counterName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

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

class UpdateCounterModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var UpdateCounterModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateCounterModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateCounterModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateCounterModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateCounterModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/{counterName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

        $json = [];
        if ($this->request->getDescription() !== null) {
            $json["description"] = $this->request->getDescription();
        }
        if ($this->request->getMetadata() !== null) {
            $json["metadata"] = $this->request->getMetadata();
        }
        if ($this->request->getPerUserLimit() !== null) {
            $json["perUserLimit"] = $this->request->getPerUserLimit();
        }
        if ($this->request->getScheduleEventId() !== null) {
            $json["scheduleEventId"] = $this->request->getScheduleEventId();
        }
        if ($this->request->getMinimumShardCount() !== null) {
            $json["minimumShardCount"] = $this->request->getMinimumShardCount();
        }
        if ($this->request->getRewards() !== null) {
            $array = [];
            foreach ($this->request->getRewards() as $item)
            {
                array_push($array, $item->toJson());
            }
            $json["rewards"] = $array;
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

class DeleteCounterModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var DeleteCounterModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DeleteCounterModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param DeleteCounterModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DeleteCounterModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            DeleteCounterModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/model/{counterName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/export";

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

class GetCurrentCounterMasterTask extends Gs2RestSessionTask {

    /**
     * @var GetCurrentCounterMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetCurrentCounterMasterTask constructor.
     * @param Gs2RestSession $session
     * @param GetCurrentCounterMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetCurrentCounterMasterRequest $request
    ) {
        parent::__construct(
            $session,
            GetCurrentCounterMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master";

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

class PreUpdateCurrentCounterMasterTask extends Gs2RestSessionTask {

    /**
     * @var PreUpdateCurrentCounterMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * PreUpdateCurrentCounterMasterTask constructor.
     * @param Gs2RestSession $session
     * @param PreUpdateCurrentCounterMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        PreUpdateCurrentCounterMasterRequest $request
    ) {
        parent::__construct(
            $session,
            PreUpdateCurrentCounterMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master";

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

class UpdateCurrentCounterMasterTask extends Gs2RestSessionTask {

    /**
     * @var UpdateCurrentCounterMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateCurrentCounterMasterTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateCurrentCounterMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateCurrentCounterMasterRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateCurrentCounterMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {
        if ($this->request->getSettings() !== null) {
            $req = new PreUpdateCurrentCounterMasterRequest();
            if ($this->request->getContextStack() !== null) {
                $req->setContextStack($this->request->getContextStack());
            }
            if ($this->request->getNamespaceName() !== null) {
                $req->setNamespaceName($this->request->getNamespaceName());
            }
            $task = new PreUpdateCurrentCounterMasterTask(
                $this->session,
                $req
            );
            /** @var PreUpdateCurrentCounterMasterResult $res */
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

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master";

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

class UpdateCurrentCounterMasterFromGitHubTask extends Gs2RestSessionTask {

    /**
     * @var UpdateCurrentCounterMasterFromGitHubRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateCurrentCounterMasterFromGitHubTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateCurrentCounterMasterFromGitHubRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateCurrentCounterMasterFromGitHubRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateCurrentCounterMasterFromGitHubResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/from_git_hub";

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

class DescribeCounterModelsTask extends Gs2RestSessionTask {

    /**
     * @var DescribeCounterModelsRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeCounterModelsTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeCounterModelsRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeCounterModelsRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeCounterModelsResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/model";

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

class GetCounterModelTask extends Gs2RestSessionTask {

    /**
     * @var GetCounterModelRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetCounterModelTask constructor.
     * @param Gs2RestSession $session
     * @param GetCounterModelRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetCounterModelRequest $request
    ) {
        parent::__construct(
            $session,
            GetCounterModelResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "global-counter", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/model/{counterName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{counterName}", $this->request->getCounterName() === null|| strlen($this->request->getCounterName()) == 0 ? "null" : $this->request->getCounterName(), $url);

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
 * GS2-GlobalCounter API client
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/
 */
class Gs2GlobalCounterRestClient extends AbstractGs2Client {

	public function __construct(Gs2RestSession $session) {
		parent::__construct($session);
	}

    /**
     * List Namespaces
     *
     * @param DescribeNamespacesRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describenamespaces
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describenamespaces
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#createnamespace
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#createnamespace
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getnamespacestatus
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getnamespacestatus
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getnamespace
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getnamespace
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#updatenamespace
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#updatenamespace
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#deletenamespace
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#deletenamespace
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getserviceversion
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getserviceversion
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#dumpuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#dumpuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#checkdumpuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#checkdumpuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#cleanuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#cleanuserdatabyuserid
     */
    public function cleanUserDataByUserId (
            CleanUserDataByUserIdRequest $request
    ): CleanUserDataByUserIdResult {
        return $this->cleanUserDataByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Check if the cleaning of the data associated with the specified user ID is complete
     *
     * @param CheckCleanUserDataByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#checkcleanuserdatabyuserid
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
     * Check if the cleaning of the data associated with the specified user ID is complete
     *
     * @param CheckCleanUserDataByUserIdRequest $request
     * @return CheckCleanUserDataByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#checkcleanuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#prepareimportuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#prepareimportuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#importuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#importuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#checkimportuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#checkimportuserdatabyuserid
     */
    public function checkImportUserDataByUserId (
            CheckImportUserDataByUserIdRequest $request
    ): CheckImportUserDataByUserIdResult {
        return $this->checkImportUserDataByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Get a Global Counter
     *
     * @param GetCounterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcounter
     */
    public function getCounterAsync(
            GetCounterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetCounterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get a Global Counter
     *
     * @param GetCounterRequest $request
     * @return GetCounterResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcounter
     */
    public function getCounter (
            GetCounterRequest $request
    ): GetCounterResult {
        return $this->getCounterAsync(
            $request
        )->wait();
    }

    /**
     * Get Global Counters for several targets at once
     *
     * @param GetCountersRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcounters
     */
    public function getCountersAsync(
            GetCountersRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetCountersTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Global Counters for several targets at once
     *
     * @param GetCountersRequest $request
     * @return GetCountersResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcounters
     */
    public function getCounters (
            GetCountersRequest $request
    ): GetCountersResult {
        return $this->getCountersAsync(
            $request
        )->wait();
    }

    /**
     * Verify the total of a Global Counter by User ID
     *
     * @param VerifyCounterValueByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#verifycountervaluebyuserid
     */
    public function verifyCounterValueByUserIdAsync(
            VerifyCounterValueByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new VerifyCounterValueByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Verify the total of a Global Counter by User ID
     *
     * @param VerifyCounterValueByUserIdRequest $request
     * @return VerifyCounterValueByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#verifycountervaluebyuserid
     */
    public function verifyCounterValueByUserId (
            VerifyCounterValueByUserIdRequest $request
    ): VerifyCounterValueByUserIdResult {
        return $this->verifyCounterValueByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Execute verification of the total of a Global Counter as a verify action
     *
     * @param VerifyCounterValueByStampTaskRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcounterverifycountervaluebyuserid
     */
    public function verifyCounterValueByStampTaskAsync(
            VerifyCounterValueByStampTaskRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new VerifyCounterValueByStampTaskTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute verification of the total of a Global Counter as a verify action
     *
     * @param VerifyCounterValueByStampTaskRequest $request
     * @return VerifyCounterValueByStampTaskResult
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcounterverifycountervaluebyuserid
     */
    public function verifyCounterValueByStampTask (
            VerifyCounterValueByStampTaskRequest $request
    ): VerifyCounterValueByStampTaskResult {
        return $this->verifyCounterValueByStampTaskAsync(
            $request
        )->wait();
    }

    /**
     * List Contributions
     *
     * @param DescribeContributionsRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describecontributions
     */
    public function describeContributionsAsync(
            DescribeContributionsRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeContributionsTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Contributions
     *
     * @param DescribeContributionsRequest $request
     * @return DescribeContributionsResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describecontributions
     */
    public function describeContributions (
            DescribeContributionsRequest $request
    ): DescribeContributionsResult {
        return $this->describeContributionsAsync(
            $request
        )->wait();
    }

    /**
     * List Contributions by User ID
     *
     * @param DescribeContributionsByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describecontributionsbyuserid
     */
    public function describeContributionsByUserIdAsync(
            DescribeContributionsByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeContributionsByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Contributions by User ID
     *
     * @param DescribeContributionsByUserIdRequest $request
     * @return DescribeContributionsByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describecontributionsbyuserid
     */
    public function describeContributionsByUserId (
            DescribeContributionsByUserIdRequest $request
    ): DescribeContributionsByUserIdResult {
        return $this->describeContributionsByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Get a Contribution
     *
     * @param GetContributionRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcontribution
     */
    public function getContributionAsync(
            GetContributionRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetContributionTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get a Contribution
     *
     * @param GetContributionRequest $request
     * @return GetContributionResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcontribution
     */
    public function getContribution (
            GetContributionRequest $request
    ): GetContributionResult {
        return $this->getContributionAsync(
            $request
        )->wait();
    }

    /**
     * Get a Contribution by User ID
     *
     * @param GetContributionByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcontributionbyuserid
     */
    public function getContributionByUserIdAsync(
            GetContributionByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetContributionByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get a Contribution by User ID
     *
     * @param GetContributionByUserIdRequest $request
     * @return GetContributionByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcontributionbyuserid
     */
    public function getContributionByUserId (
            GetContributionByUserIdRequest $request
    ): GetContributionByUserIdResult {
        return $this->getContributionByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Add to a Global Counter by User ID
     *
     * @param IncreaseByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#increasebyuserid
     */
    public function increaseByUserIdAsync(
            IncreaseByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new IncreaseByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Add to a Global Counter by User ID
     *
     * @param IncreaseByUserIdRequest $request
     * @return IncreaseByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#increasebyuserid
     */
    public function increaseByUserId (
            IncreaseByUserIdRequest $request
    ): IncreaseByUserIdResult {
        return $this->increaseByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Count up a Global Counter by User ID
     *
     * @param CountUpByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#countupbyuserid
     */
    public function countUpByUserIdAsync(
            CountUpByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CountUpByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Count up a Global Counter by User ID
     *
     * @param CountUpByUserIdRequest $request
     * @return CountUpByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#countupbyuserid
     */
    public function countUpByUserId (
            CountUpByUserIdRequest $request
    ): CountUpByUserIdResult {
        return $this->countUpByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Subtract from a Global Counter by User ID
     *
     * @param DecreaseByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#decreasebyuserid
     */
    public function decreaseByUserIdAsync(
            DecreaseByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DecreaseByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Subtract from a Global Counter by User ID
     *
     * @param DecreaseByUserIdRequest $request
     * @return DecreaseByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#decreasebyuserid
     */
    public function decreaseByUserId (
            DecreaseByUserIdRequest $request
    ): DecreaseByUserIdResult {
        return $this->decreaseByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Verify a Contribution by User ID
     *
     * @param VerifyContributionByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#verifycontributionbyuserid
     */
    public function verifyContributionByUserIdAsync(
            VerifyContributionByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new VerifyContributionByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Verify a Contribution by User ID
     *
     * @param VerifyContributionByUserIdRequest $request
     * @return VerifyContributionByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#verifycontributionbyuserid
     */
    public function verifyContributionByUserId (
            VerifyContributionByUserIdRequest $request
    ): VerifyContributionByUserIdResult {
        return $this->verifyContributionByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Execute addition to a Global Counter as an acquire action
     *
     * @param IncreaseByStampSheetRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcounterincreasebyuserid
     */
    public function increaseByStampSheetAsync(
            IncreaseByStampSheetRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new IncreaseByStampSheetTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute addition to a Global Counter as an acquire action
     *
     * @param IncreaseByStampSheetRequest $request
     * @return IncreaseByStampSheetResult
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcounterincreasebyuserid
     */
    public function increaseByStampSheet (
            IncreaseByStampSheetRequest $request
    ): IncreaseByStampSheetResult {
        return $this->increaseByStampSheetAsync(
            $request
        )->wait();
    }

    /**
     * Execute count-up of a Global Counter as a consume action
     *
     * @param CountUpByStampTaskRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcountercountupbyuserid
     */
    public function countUpByStampTaskAsync(
            CountUpByStampTaskRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CountUpByStampTaskTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute count-up of a Global Counter as a consume action
     *
     * @param CountUpByStampTaskRequest $request
     * @return CountUpByStampTaskResult
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcountercountupbyuserid
     */
    public function countUpByStampTask (
            CountUpByStampTaskRequest $request
    ): CountUpByStampTaskResult {
        return $this->countUpByStampTaskAsync(
            $request
        )->wait();
    }

    /**
     * Execute subtraction from a Global Counter as a consume action
     *
     * @param DecreaseByStampTaskRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcounterdecreasebyuserid
     */
    public function decreaseByStampTaskAsync(
            DecreaseByStampTaskRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DecreaseByStampTaskTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute subtraction from a Global Counter as a consume action
     *
     * @param DecreaseByStampTaskRequest $request
     * @return DecreaseByStampTaskResult
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcounterdecreasebyuserid
     */
    public function decreaseByStampTask (
            DecreaseByStampTaskRequest $request
    ): DecreaseByStampTaskResult {
        return $this->decreaseByStampTaskAsync(
            $request
        )->wait();
    }

    /**
     * Execute verification of a Contribution as a verify action
     *
     * @param VerifyContributionByStampTaskRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcounterverifycontributionbyuserid
     */
    public function verifyContributionByStampTaskAsync(
            VerifyContributionByStampTaskRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new VerifyContributionByStampTaskTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute verification of a Contribution as a verify action
     *
     * @param VerifyContributionByStampTaskRequest $request
     * @return VerifyContributionByStampTaskResult
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcounterverifycontributionbyuserid
     */
    public function verifyContributionByStampTask (
            VerifyContributionByStampTaskRequest $request
    ): VerifyContributionByStampTaskResult {
        return $this->verifyContributionByStampTaskAsync(
            $request
        )->wait();
    }

    /**
     * List Received Rewards
     *
     * @param DescribeReceivedRewardsRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describereceivedrewards
     */
    public function describeReceivedRewardsAsync(
            DescribeReceivedRewardsRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeReceivedRewardsTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Received Rewards
     *
     * @param DescribeReceivedRewardsRequest $request
     * @return DescribeReceivedRewardsResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describereceivedrewards
     */
    public function describeReceivedRewards (
            DescribeReceivedRewardsRequest $request
    ): DescribeReceivedRewardsResult {
        return $this->describeReceivedRewardsAsync(
            $request
        )->wait();
    }

    /**
     * List Received Rewards by User ID
     *
     * @param DescribeReceivedRewardsByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describereceivedrewardsbyuserid
     */
    public function describeReceivedRewardsByUserIdAsync(
            DescribeReceivedRewardsByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeReceivedRewardsByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Received Rewards by User ID
     *
     * @param DescribeReceivedRewardsByUserIdRequest $request
     * @return DescribeReceivedRewardsByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describereceivedrewardsbyuserid
     */
    public function describeReceivedRewardsByUserId (
            DescribeReceivedRewardsByUserIdRequest $request
    ): DescribeReceivedRewardsByUserIdResult {
        return $this->describeReceivedRewardsByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Get a Received Reward
     *
     * @param GetReceivedRewardRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getreceivedreward
     */
    public function getReceivedRewardAsync(
            GetReceivedRewardRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetReceivedRewardTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get a Received Reward
     *
     * @param GetReceivedRewardRequest $request
     * @return GetReceivedRewardResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getreceivedreward
     */
    public function getReceivedReward (
            GetReceivedRewardRequest $request
    ): GetReceivedRewardResult {
        return $this->getReceivedRewardAsync(
            $request
        )->wait();
    }

    /**
     * Get a Received Reward by User ID
     *
     * @param GetReceivedRewardByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getreceivedrewardbyuserid
     */
    public function getReceivedRewardByUserIdAsync(
            GetReceivedRewardByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetReceivedRewardByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get a Received Reward by User ID
     *
     * @param GetReceivedRewardByUserIdRequest $request
     * @return GetReceivedRewardByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getreceivedrewardbyuserid
     */
    public function getReceivedRewardByUserId (
            GetReceivedRewardByUserIdRequest $request
    ): GetReceivedRewardByUserIdResult {
        return $this->getReceivedRewardByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Receive a Global Counter Reward
     *
     * @param ReceiveRewardRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#receivereward
     */
    public function receiveRewardAsync(
            ReceiveRewardRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new ReceiveRewardTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Receive a Global Counter Reward
     *
     * @param ReceiveRewardRequest $request
     * @return ReceiveRewardResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#receivereward
     */
    public function receiveReward (
            ReceiveRewardRequest $request
    ): ReceiveRewardResult {
        return $this->receiveRewardAsync(
            $request
        )->wait();
    }

    /**
     * Receive a Global Counter Reward by User ID
     *
     * @param ReceiveRewardByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#receiverewardbyuserid
     */
    public function receiveRewardByUserIdAsync(
            ReceiveRewardByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new ReceiveRewardByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Receive a Global Counter Reward by User ID
     *
     * @param ReceiveRewardByUserIdRequest $request
     * @return ReceiveRewardByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#receiverewardbyuserid
     */
    public function receiveRewardByUserId (
            ReceiveRewardByUserIdRequest $request
    ): ReceiveRewardByUserIdResult {
        return $this->receiveRewardByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Record a Global Counter Reward as received by User ID
     *
     * @param MarkReceivedByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#markreceivedbyuserid
     */
    public function markReceivedByUserIdAsync(
            MarkReceivedByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new MarkReceivedByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Record a Global Counter Reward as received by User ID
     *
     * @param MarkReceivedByUserIdRequest $request
     * @return MarkReceivedByUserIdResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#markreceivedbyuserid
     */
    public function markReceivedByUserId (
            MarkReceivedByUserIdRequest $request
    ): MarkReceivedByUserIdResult {
        return $this->markReceivedByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Execute recording a Global Counter Reward as received as a consume action
     *
     * @param MarkReceivedByStampTaskRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcountermarkreceivedbyuserid
     */
    public function markReceivedByStampTaskAsync(
            MarkReceivedByStampTaskRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new MarkReceivedByStampTaskTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute recording a Global Counter Reward as received as a consume action
     *
     * @param MarkReceivedByStampTaskRequest $request
     * @return MarkReceivedByStampTaskResult
     * @see https://docs.gs2.io/api_reference/global_counter/stamp_sheet/#gs2globalcountermarkreceivedbyuserid
     */
    public function markReceivedByStampTask (
            MarkReceivedByStampTaskRequest $request
    ): MarkReceivedByStampTaskResult {
        return $this->markReceivedByStampTaskAsync(
            $request
        )->wait();
    }

    /**
     * List Global Counter Model Masters
     *
     * @param DescribeCounterModelMastersRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describecountermodelmasters
     */
    public function describeCounterModelMastersAsync(
            DescribeCounterModelMastersRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeCounterModelMastersTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Global Counter Model Masters
     *
     * @param DescribeCounterModelMastersRequest $request
     * @return DescribeCounterModelMastersResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describecountermodelmasters
     */
    public function describeCounterModelMasters (
            DescribeCounterModelMastersRequest $request
    ): DescribeCounterModelMastersResult {
        return $this->describeCounterModelMastersAsync(
            $request
        )->wait();
    }

    /**
     * Create Global Counter Model Master
     *
     * @param CreateCounterModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#createcountermodelmaster
     */
    public function createCounterModelMasterAsync(
            CreateCounterModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CreateCounterModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Create Global Counter Model Master
     *
     * @param CreateCounterModelMasterRequest $request
     * @return CreateCounterModelMasterResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#createcountermodelmaster
     */
    public function createCounterModelMaster (
            CreateCounterModelMasterRequest $request
    ): CreateCounterModelMasterResult {
        return $this->createCounterModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Get a Global Counter Model Master
     *
     * @param GetCounterModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcountermodelmaster
     */
    public function getCounterModelMasterAsync(
            GetCounterModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetCounterModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get a Global Counter Model Master
     *
     * @param GetCounterModelMasterRequest $request
     * @return GetCounterModelMasterResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcountermodelmaster
     */
    public function getCounterModelMaster (
            GetCounterModelMasterRequest $request
    ): GetCounterModelMasterResult {
        return $this->getCounterModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update Global Counter Model Master
     *
     * @param UpdateCounterModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#updatecountermodelmaster
     */
    public function updateCounterModelMasterAsync(
            UpdateCounterModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateCounterModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update Global Counter Model Master
     *
     * @param UpdateCounterModelMasterRequest $request
     * @return UpdateCounterModelMasterResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#updatecountermodelmaster
     */
    public function updateCounterModelMaster (
            UpdateCounterModelMasterRequest $request
    ): UpdateCounterModelMasterResult {
        return $this->updateCounterModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Delete Global Counter Model Master
     *
     * @param DeleteCounterModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#deletecountermodelmaster
     */
    public function deleteCounterModelMasterAsync(
            DeleteCounterModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DeleteCounterModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Delete Global Counter Model Master
     *
     * @param DeleteCounterModelMasterRequest $request
     * @return DeleteCounterModelMasterResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#deletecountermodelmaster
     */
    public function deleteCounterModelMaster (
            DeleteCounterModelMasterRequest $request
    ): DeleteCounterModelMasterResult {
        return $this->deleteCounterModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Export Global Counter Model Master in a master data format that can be activated
     *
     * @param ExportMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#exportmaster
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
     * Export Global Counter Model Master in a master data format that can be activated
     *
     * @param ExportMasterRequest $request
     * @return ExportMasterResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#exportmaster
     */
    public function exportMaster (
            ExportMasterRequest $request
    ): ExportMasterResult {
        return $this->exportMasterAsync(
            $request
        )->wait();
    }

    /**
     * Get currently active Global Counter Model master data
     *
     * @param GetCurrentCounterMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcurrentcountermaster
     */
    public function getCurrentCounterMasterAsync(
            GetCurrentCounterMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetCurrentCounterMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get currently active Global Counter Model master data
     *
     * @param GetCurrentCounterMasterRequest $request
     * @return GetCurrentCounterMasterResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcurrentcountermaster
     */
    public function getCurrentCounterMaster (
            GetCurrentCounterMasterRequest $request
    ): GetCurrentCounterMasterResult {
        return $this->getCurrentCounterMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update currently active Global Counter Model master data (3-phase version)
     *
     * @param PreUpdateCurrentCounterMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#preupdatecurrentcountermaster
     */
    public function preUpdateCurrentCounterMasterAsync(
            PreUpdateCurrentCounterMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new PreUpdateCurrentCounterMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update currently active Global Counter Model master data (3-phase version)
     *
     * @param PreUpdateCurrentCounterMasterRequest $request
     * @return PreUpdateCurrentCounterMasterResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#preupdatecurrentcountermaster
     */
    public function preUpdateCurrentCounterMaster (
            PreUpdateCurrentCounterMasterRequest $request
    ): PreUpdateCurrentCounterMasterResult {
        return $this->preUpdateCurrentCounterMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update currently active Global Counter Model master data
     *
     * @param UpdateCurrentCounterMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#updatecurrentcountermaster
     */
    public function updateCurrentCounterMasterAsync(
            UpdateCurrentCounterMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateCurrentCounterMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update currently active Global Counter Model master data
     *
     * @param UpdateCurrentCounterMasterRequest $request
     * @return UpdateCurrentCounterMasterResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#updatecurrentcountermaster
     */
    public function updateCurrentCounterMaster (
            UpdateCurrentCounterMasterRequest $request
    ): UpdateCurrentCounterMasterResult {
        return $this->updateCurrentCounterMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update currently active Global Counter Model master data from GitHub
     *
     * @param UpdateCurrentCounterMasterFromGitHubRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#updatecurrentcountermasterfromgithub
     */
    public function updateCurrentCounterMasterFromGitHubAsync(
            UpdateCurrentCounterMasterFromGitHubRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateCurrentCounterMasterFromGitHubTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update currently active Global Counter Model master data from GitHub
     *
     * @param UpdateCurrentCounterMasterFromGitHubRequest $request
     * @return UpdateCurrentCounterMasterFromGitHubResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#updatecurrentcountermasterfromgithub
     */
    public function updateCurrentCounterMasterFromGitHub (
            UpdateCurrentCounterMasterFromGitHubRequest $request
    ): UpdateCurrentCounterMasterFromGitHubResult {
        return $this->updateCurrentCounterMasterFromGitHubAsync(
            $request
        )->wait();
    }

    /**
     * List Global Counter Models
     *
     * @param DescribeCounterModelsRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describecountermodels
     */
    public function describeCounterModelsAsync(
            DescribeCounterModelsRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeCounterModelsTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Global Counter Models
     *
     * @param DescribeCounterModelsRequest $request
     * @return DescribeCounterModelsResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#describecountermodels
     */
    public function describeCounterModels (
            DescribeCounterModelsRequest $request
    ): DescribeCounterModelsResult {
        return $this->describeCounterModelsAsync(
            $request
        )->wait();
    }

    /**
     * Get Global Counter Model
     *
     * @param GetCounterModelRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcountermodel
     */
    public function getCounterModelAsync(
            GetCounterModelRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetCounterModelTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Global Counter Model
     *
     * @param GetCounterModelRequest $request
     * @return GetCounterModelResult
     * @see https://docs.gs2.io/api_reference/global_counter/sdk/#getcountermodel
     */
    public function getCounterModel (
            GetCounterModelRequest $request
    ): GetCounterModelResult {
        return $this->getCounterModelAsync(
            $request
        )->wait();
    }
}