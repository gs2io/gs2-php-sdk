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

namespace Gs2\SeasonRating;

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


use Gs2\SeasonRating\Request\DescribeNamespacesRequest;
use Gs2\SeasonRating\Result\DescribeNamespacesResult;
use Gs2\SeasonRating\Request\CreateNamespaceRequest;
use Gs2\SeasonRating\Result\CreateNamespaceResult;
use Gs2\SeasonRating\Request\GetNamespaceStatusRequest;
use Gs2\SeasonRating\Result\GetNamespaceStatusResult;
use Gs2\SeasonRating\Request\GetNamespaceRequest;
use Gs2\SeasonRating\Result\GetNamespaceResult;
use Gs2\SeasonRating\Request\UpdateNamespaceRequest;
use Gs2\SeasonRating\Result\UpdateNamespaceResult;
use Gs2\SeasonRating\Request\DeleteNamespaceRequest;
use Gs2\SeasonRating\Result\DeleteNamespaceResult;
use Gs2\SeasonRating\Request\GetServiceVersionRequest;
use Gs2\SeasonRating\Result\GetServiceVersionResult;
use Gs2\SeasonRating\Request\DumpUserDataByUserIdRequest;
use Gs2\SeasonRating\Result\DumpUserDataByUserIdResult;
use Gs2\SeasonRating\Request\CheckDumpUserDataByUserIdRequest;
use Gs2\SeasonRating\Result\CheckDumpUserDataByUserIdResult;
use Gs2\SeasonRating\Request\CleanUserDataByUserIdRequest;
use Gs2\SeasonRating\Result\CleanUserDataByUserIdResult;
use Gs2\SeasonRating\Request\CheckCleanUserDataByUserIdRequest;
use Gs2\SeasonRating\Result\CheckCleanUserDataByUserIdResult;
use Gs2\SeasonRating\Request\PrepareImportUserDataByUserIdRequest;
use Gs2\SeasonRating\Result\PrepareImportUserDataByUserIdResult;
use Gs2\SeasonRating\Request\ImportUserDataByUserIdRequest;
use Gs2\SeasonRating\Result\ImportUserDataByUserIdResult;
use Gs2\SeasonRating\Request\CheckImportUserDataByUserIdRequest;
use Gs2\SeasonRating\Result\CheckImportUserDataByUserIdResult;
use Gs2\SeasonRating\Request\DescribeMatchSessionsRequest;
use Gs2\SeasonRating\Result\DescribeMatchSessionsResult;
use Gs2\SeasonRating\Request\CreateMatchSessionRequest;
use Gs2\SeasonRating\Result\CreateMatchSessionResult;
use Gs2\SeasonRating\Request\GetMatchSessionRequest;
use Gs2\SeasonRating\Result\GetMatchSessionResult;
use Gs2\SeasonRating\Request\DeleteMatchSessionRequest;
use Gs2\SeasonRating\Result\DeleteMatchSessionResult;
use Gs2\SeasonRating\Request\DescribeSeasonModelMastersRequest;
use Gs2\SeasonRating\Result\DescribeSeasonModelMastersResult;
use Gs2\SeasonRating\Request\CreateSeasonModelMasterRequest;
use Gs2\SeasonRating\Result\CreateSeasonModelMasterResult;
use Gs2\SeasonRating\Request\GetSeasonModelMasterRequest;
use Gs2\SeasonRating\Result\GetSeasonModelMasterResult;
use Gs2\SeasonRating\Request\UpdateSeasonModelMasterRequest;
use Gs2\SeasonRating\Result\UpdateSeasonModelMasterResult;
use Gs2\SeasonRating\Request\DeleteSeasonModelMasterRequest;
use Gs2\SeasonRating\Result\DeleteSeasonModelMasterResult;
use Gs2\SeasonRating\Request\DescribeSeasonModelsRequest;
use Gs2\SeasonRating\Result\DescribeSeasonModelsResult;
use Gs2\SeasonRating\Request\GetSeasonModelRequest;
use Gs2\SeasonRating\Result\GetSeasonModelResult;
use Gs2\SeasonRating\Request\ExportMasterRequest;
use Gs2\SeasonRating\Result\ExportMasterResult;
use Gs2\SeasonRating\Request\GetCurrentSeasonModelMasterRequest;
use Gs2\SeasonRating\Result\GetCurrentSeasonModelMasterResult;
use Gs2\SeasonRating\Request\PreUpdateCurrentSeasonModelMasterRequest;
use Gs2\SeasonRating\Result\PreUpdateCurrentSeasonModelMasterResult;
use Gs2\SeasonRating\Request\UpdateCurrentSeasonModelMasterRequest;
use Gs2\SeasonRating\Result\UpdateCurrentSeasonModelMasterResult;
use Gs2\SeasonRating\Request\UpdateCurrentSeasonModelMasterFromGitHubRequest;
use Gs2\SeasonRating\Result\UpdateCurrentSeasonModelMasterFromGitHubResult;
use Gs2\SeasonRating\Request\GetBallotRequest;
use Gs2\SeasonRating\Result\GetBallotResult;
use Gs2\SeasonRating\Request\GetBallotByUserIdRequest;
use Gs2\SeasonRating\Result\GetBallotByUserIdResult;
use Gs2\SeasonRating\Request\VoteRequest;
use Gs2\SeasonRating\Result\VoteResult;
use Gs2\SeasonRating\Request\VoteMultipleRequest;
use Gs2\SeasonRating\Result\VoteMultipleResult;
use Gs2\SeasonRating\Request\CommitVoteRequest;
use Gs2\SeasonRating\Result\CommitVoteResult;
use Gs2\SeasonRating\Request\DescribeParticipationsRequest;
use Gs2\SeasonRating\Result\DescribeParticipationsResult;
use Gs2\SeasonRating\Request\DescribeParticipationsByUserIdRequest;
use Gs2\SeasonRating\Result\DescribeParticipationsByUserIdResult;
use Gs2\SeasonRating\Request\GetParticipationRequest;
use Gs2\SeasonRating\Result\GetParticipationResult;
use Gs2\SeasonRating\Request\GetParticipationByUserIdRequest;
use Gs2\SeasonRating\Result\GetParticipationByUserIdResult;
use Gs2\SeasonRating\Request\DescribeReceivedSeasonRewardsRequest;
use Gs2\SeasonRating\Result\DescribeReceivedSeasonRewardsResult;
use Gs2\SeasonRating\Request\DescribeReceivedSeasonRewardsByUserIdRequest;
use Gs2\SeasonRating\Result\DescribeReceivedSeasonRewardsByUserIdResult;
use Gs2\SeasonRating\Request\GetReceivedSeasonRewardRequest;
use Gs2\SeasonRating\Result\GetReceivedSeasonRewardResult;
use Gs2\SeasonRating\Request\GetReceivedSeasonRewardByUserIdRequest;
use Gs2\SeasonRating\Result\GetReceivedSeasonRewardByUserIdResult;
use Gs2\SeasonRating\Request\ReceiveSeasonRewardRequest;
use Gs2\SeasonRating\Result\ReceiveSeasonRewardResult;
use Gs2\SeasonRating\Request\ReceiveSeasonRewardByUserIdRequest;
use Gs2\SeasonRating\Result\ReceiveSeasonRewardByUserIdResult;
use Gs2\SeasonRating\Request\MarkSeasonRewardReceivedByUserIdRequest;
use Gs2\SeasonRating\Result\MarkSeasonRewardReceivedByUserIdResult;
use Gs2\SeasonRating\Request\MarkSeasonRewardReceivedByStampTaskRequest;
use Gs2\SeasonRating\Result\MarkSeasonRewardReceivedByStampTaskResult;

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/";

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
        if ($this->request->getChangeRatingNotification() !== null) {
            $json["changeRatingNotification"] = $this->request->getChangeRatingNotification()->toJson();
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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/status";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}";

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
        if ($this->request->getChangeRatingNotification() !== null) {
            $json["changeRatingNotification"] = $this->request->getChangeRatingNotification()->toJson();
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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/version";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/dump/user/{userId}";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/dump/user/{userId}";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/clean/user/{userId}";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/clean/user/{userId}";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/import/user/{userId}/prepare";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/import/user/{userId}";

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/system/import/user/{userId}/{uploadToken}";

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

class DescribeMatchSessionsTask extends Gs2RestSessionTask {

    /**
     * @var DescribeMatchSessionsRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeMatchSessionsTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeMatchSessionsRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeMatchSessionsRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeMatchSessionsResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/session";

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

class CreateMatchSessionTask extends Gs2RestSessionTask {

    /**
     * @var CreateMatchSessionRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CreateMatchSessionTask constructor.
     * @param Gs2RestSession $session
     * @param CreateMatchSessionRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CreateMatchSessionRequest $request
    ) {
        parent::__construct(
            $session,
            CreateMatchSessionResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/session";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getSessionName() !== null) {
            $json["sessionName"] = $this->request->getSessionName();
        }
        if ($this->request->getTtlSeconds() !== null) {
            $json["ttlSeconds"] = $this->request->getTtlSeconds();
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

class GetMatchSessionTask extends Gs2RestSessionTask {

    /**
     * @var GetMatchSessionRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetMatchSessionTask constructor.
     * @param Gs2RestSession $session
     * @param GetMatchSessionRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetMatchSessionRequest $request
    ) {
        parent::__construct(
            $session,
            GetMatchSessionResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/session/{sessionName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{sessionName}", $this->request->getSessionName() === null|| strlen($this->request->getSessionName()) == 0 ? "null" : $this->request->getSessionName(), $url);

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

class DeleteMatchSessionTask extends Gs2RestSessionTask {

    /**
     * @var DeleteMatchSessionRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DeleteMatchSessionTask constructor.
     * @param Gs2RestSession $session
     * @param DeleteMatchSessionRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DeleteMatchSessionRequest $request
    ) {
        parent::__construct(
            $session,
            DeleteMatchSessionResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/session/{sessionName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{sessionName}", $this->request->getSessionName() === null|| strlen($this->request->getSessionName()) == 0 ? "null" : $this->request->getSessionName(), $url);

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

class DescribeSeasonModelMastersTask extends Gs2RestSessionTask {

    /**
     * @var DescribeSeasonModelMastersRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeSeasonModelMastersTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeSeasonModelMastersRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeSeasonModelMastersRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeSeasonModelMastersResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/rating";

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

class CreateSeasonModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var CreateSeasonModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CreateSeasonModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param CreateSeasonModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CreateSeasonModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            CreateSeasonModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/rating";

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
        if ($this->request->getTiers() !== null) {
            $array = [];
            foreach ($this->request->getTiers() as $item)
            {
                array_push($array, $item->toJson());
            }
            $json["tiers"] = $array;
        }
        if ($this->request->getExperienceModelId() !== null) {
            $json["experienceModelId"] = $this->request->getExperienceModelId();
        }
        if ($this->request->getChallengePeriodEventId() !== null) {
            $json["challengePeriodEventId"] = $this->request->getChallengePeriodEventId();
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

class GetSeasonModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var GetSeasonModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetSeasonModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param GetSeasonModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetSeasonModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            GetSeasonModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/rating/{seasonName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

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

class UpdateSeasonModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var UpdateSeasonModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateSeasonModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateSeasonModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateSeasonModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateSeasonModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/rating/{seasonName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

        $json = [];
        if ($this->request->getDescription() !== null) {
            $json["description"] = $this->request->getDescription();
        }
        if ($this->request->getMetadata() !== null) {
            $json["metadata"] = $this->request->getMetadata();
        }
        if ($this->request->getTiers() !== null) {
            $array = [];
            foreach ($this->request->getTiers() as $item)
            {
                array_push($array, $item->toJson());
            }
            $json["tiers"] = $array;
        }
        if ($this->request->getExperienceModelId() !== null) {
            $json["experienceModelId"] = $this->request->getExperienceModelId();
        }
        if ($this->request->getChallengePeriodEventId() !== null) {
            $json["challengePeriodEventId"] = $this->request->getChallengePeriodEventId();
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

class DeleteSeasonModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var DeleteSeasonModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DeleteSeasonModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param DeleteSeasonModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DeleteSeasonModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            DeleteSeasonModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/rating/{seasonName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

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

class DescribeSeasonModelsTask extends Gs2RestSessionTask {

    /**
     * @var DescribeSeasonModelsRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeSeasonModelsTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeSeasonModelsRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeSeasonModelsRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeSeasonModelsResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/rating";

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

class GetSeasonModelTask extends Gs2RestSessionTask {

    /**
     * @var GetSeasonModelRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetSeasonModelTask constructor.
     * @param Gs2RestSession $session
     * @param GetSeasonModelRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetSeasonModelRequest $request
    ) {
        parent::__construct(
            $session,
            GetSeasonModelResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/rating/{seasonName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/export";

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

class GetCurrentSeasonModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var GetCurrentSeasonModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetCurrentSeasonModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param GetCurrentSeasonModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetCurrentSeasonModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            GetCurrentSeasonModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master";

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

class PreUpdateCurrentSeasonModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var PreUpdateCurrentSeasonModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * PreUpdateCurrentSeasonModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param PreUpdateCurrentSeasonModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        PreUpdateCurrentSeasonModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            PreUpdateCurrentSeasonModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master";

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

class UpdateCurrentSeasonModelMasterTask extends Gs2RestSessionTask {

    /**
     * @var UpdateCurrentSeasonModelMasterRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateCurrentSeasonModelMasterTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateCurrentSeasonModelMasterRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateCurrentSeasonModelMasterRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateCurrentSeasonModelMasterResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {
        if ($this->request->getSettings() !== null) {
            $req = new PreUpdateCurrentSeasonModelMasterRequest();
            if ($this->request->getContextStack() !== null) {
                $req->setContextStack($this->request->getContextStack());
            }
            if ($this->request->getNamespaceName() !== null) {
                $req->setNamespaceName($this->request->getNamespaceName());
            }
            $task = new PreUpdateCurrentSeasonModelMasterTask(
                $this->session,
                $req
            );
            /** @var PreUpdateCurrentSeasonModelMasterResult $res */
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

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master";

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

class UpdateCurrentSeasonModelMasterFromGitHubTask extends Gs2RestSessionTask {

    /**
     * @var UpdateCurrentSeasonModelMasterFromGitHubRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * UpdateCurrentSeasonModelMasterFromGitHubTask constructor.
     * @param Gs2RestSession $session
     * @param UpdateCurrentSeasonModelMasterFromGitHubRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        UpdateCurrentSeasonModelMasterFromGitHubRequest $request
    ) {
        parent::__construct(
            $session,
            UpdateCurrentSeasonModelMasterFromGitHubResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/master/from_git_hub";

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

class GetBallotTask extends Gs2RestSessionTask {

    /**
     * @var GetBallotRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetBallotTask constructor.
     * @param Gs2RestSession $session
     * @param GetBallotRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetBallotRequest $request
    ) {
        parent::__construct(
            $session,
            GetBallotResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/vote/{seasonName}/{sessionName}/ballot";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);
        $url = str_replace("{sessionName}", $this->request->getSessionName() === null|| strlen($this->request->getSessionName()) == 0 ? "null" : $this->request->getSessionName(), $url);

        $json = [];
        if ($this->request->getNumberOfPlayer() !== null) {
            $json["numberOfPlayer"] = $this->request->getNumberOfPlayer();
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
        if ($this->request->getAccessToken() !== null) {
            $this->builder->setHeader("X-GS2-ACCESS-TOKEN", $this->request->getAccessToken());
        }

        return parent::executeImpl();
    }
}

class GetBallotByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var GetBallotByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetBallotByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param GetBallotByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetBallotByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            GetBallotByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/vote/{seasonName}/{sessionName}/ballot";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);
        $url = str_replace("{sessionName}", $this->request->getSessionName() === null|| strlen($this->request->getSessionName()) == 0 ? "null" : $this->request->getSessionName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);

        $json = [];
        if ($this->request->getNumberOfPlayer() !== null) {
            $json["numberOfPlayer"] = $this->request->getNumberOfPlayer();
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
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class VoteTask extends Gs2RestSessionTask {

    /**
     * @var VoteRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * VoteTask constructor.
     * @param Gs2RestSession $session
     * @param VoteRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        VoteRequest $request
    ) {
        parent::__construct(
            $session,
            VoteResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/action/vote";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getBallotBody() !== null) {
            $json["ballotBody"] = $this->request->getBallotBody();
        }
        if ($this->request->getBallotSignature() !== null) {
            $json["ballotSignature"] = $this->request->getBallotSignature();
        }
        if ($this->request->getGameResults() !== null) {
            $array = [];
            foreach ($this->request->getGameResults() as $item)
            {
                array_push($array, $item->toJson());
            }
            $json["gameResults"] = $array;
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

class VoteMultipleTask extends Gs2RestSessionTask {

    /**
     * @var VoteMultipleRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * VoteMultipleTask constructor.
     * @param Gs2RestSession $session
     * @param VoteMultipleRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        VoteMultipleRequest $request
    ) {
        parent::__construct(
            $session,
            VoteMultipleResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/action/vote/multiple";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);

        $json = [];
        if ($this->request->getSignedBallots() !== null) {
            $array = [];
            foreach ($this->request->getSignedBallots() as $item)
            {
                array_push($array, $item->toJson());
            }
            $json["signedBallots"] = $array;
        }
        if ($this->request->getGameResults() !== null) {
            $array = [];
            foreach ($this->request->getGameResults() as $item)
            {
                array_push($array, $item->toJson());
            }
            $json["gameResults"] = $array;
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

class CommitVoteTask extends Gs2RestSessionTask {

    /**
     * @var CommitVoteRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * CommitVoteTask constructor.
     * @param Gs2RestSession $session
     * @param CommitVoteRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        CommitVoteRequest $request
    ) {
        parent::__construct(
            $session,
            CommitVoteResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/vote/{seasonName}/{sessionName}/action/vote/commit";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);
        $url = str_replace("{sessionName}", $this->request->getSessionName() === null|| strlen($this->request->getSessionName()) == 0 ? "null" : $this->request->getSessionName(), $url);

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

class DescribeParticipationsTask extends Gs2RestSessionTask {

    /**
     * @var DescribeParticipationsRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeParticipationsTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeParticipationsRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeParticipationsRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeParticipationsResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/participation";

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

class DescribeParticipationsByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DescribeParticipationsByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeParticipationsByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeParticipationsByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeParticipationsByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeParticipationsByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/participation";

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

class GetParticipationTask extends Gs2RestSessionTask {

    /**
     * @var GetParticipationRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetParticipationTask constructor.
     * @param Gs2RestSession $session
     * @param GetParticipationRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetParticipationRequest $request
    ) {
        parent::__construct(
            $session,
            GetParticipationResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/participation/{seasonName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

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

class GetParticipationByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var GetParticipationByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetParticipationByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param GetParticipationByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetParticipationByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            GetParticipationByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/participation/{seasonName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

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

class DescribeReceivedSeasonRewardsTask extends Gs2RestSessionTask {

    /**
     * @var DescribeReceivedSeasonRewardsRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeReceivedSeasonRewardsTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeReceivedSeasonRewardsRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeReceivedSeasonRewardsRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeReceivedSeasonRewardsResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/reward/received";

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

class DescribeReceivedSeasonRewardsByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var DescribeReceivedSeasonRewardsByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * DescribeReceivedSeasonRewardsByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param DescribeReceivedSeasonRewardsByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        DescribeReceivedSeasonRewardsByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            DescribeReceivedSeasonRewardsByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/reward/received";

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

class GetReceivedSeasonRewardTask extends Gs2RestSessionTask {

    /**
     * @var GetReceivedSeasonRewardRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetReceivedSeasonRewardTask constructor.
     * @param Gs2RestSession $session
     * @param GetReceivedSeasonRewardRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetReceivedSeasonRewardRequest $request
    ) {
        parent::__construct(
            $session,
            GetReceivedSeasonRewardResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/reward/received/{seasonName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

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

class GetReceivedSeasonRewardByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var GetReceivedSeasonRewardByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * GetReceivedSeasonRewardByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param GetReceivedSeasonRewardByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        GetReceivedSeasonRewardByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            GetReceivedSeasonRewardByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/reward/received/{seasonName}";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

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

class ReceiveSeasonRewardTask extends Gs2RestSessionTask {

    /**
     * @var ReceiveSeasonRewardRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * ReceiveSeasonRewardTask constructor.
     * @param Gs2RestSession $session
     * @param ReceiveSeasonRewardRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        ReceiveSeasonRewardRequest $request
    ) {
        parent::__construct(
            $session,
            ReceiveSeasonRewardResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/me/reward/{seasonName}/receive";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

        $json = [];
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

class ReceiveSeasonRewardByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var ReceiveSeasonRewardByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * ReceiveSeasonRewardByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param ReceiveSeasonRewardByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        ReceiveSeasonRewardByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            ReceiveSeasonRewardByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/reward/{seasonName}/receive";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

        $json = [];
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

class MarkSeasonRewardReceivedByUserIdTask extends Gs2RestSessionTask {

    /**
     * @var MarkSeasonRewardReceivedByUserIdRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * MarkSeasonRewardReceivedByUserIdTask constructor.
     * @param Gs2RestSession $session
     * @param MarkSeasonRewardReceivedByUserIdRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        MarkSeasonRewardReceivedByUserIdRequest $request
    ) {
        parent::__construct(
            $session,
            MarkSeasonRewardReceivedByUserIdResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/{namespaceName}/user/{userId}/reward/{seasonName}/received/mark";

        $url = str_replace("{namespaceName}", $this->request->getNamespaceName() === null|| strlen($this->request->getNamespaceName()) == 0 ? "null" : $this->request->getNamespaceName(), $url);
        $url = str_replace("{userId}", $this->request->getUserId() === null|| strlen($this->request->getUserId()) == 0 ? "null" : $this->request->getUserId(), $url);
        $url = str_replace("{seasonName}", $this->request->getSeasonName() === null|| strlen($this->request->getSeasonName()) == 0 ? "null" : $this->request->getSeasonName(), $url);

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
        if ($this->request->getDuplicationAvoider() !== null) {
            $this->builder->setHeader("X-GS2-DUPLICATION-AVOIDER", $this->request->getDuplicationAvoider());
        }
        if ($this->request->getTimeOffsetToken() !== null) {
            $this->builder->setHeader("X-GS2-TIME-OFFSET-TOKEN", $this->request->getTimeOffsetToken());
        }

        return parent::executeImpl();
    }
}

class MarkSeasonRewardReceivedByStampTaskTask extends Gs2RestSessionTask {

    /**
     * @var MarkSeasonRewardReceivedByStampTaskRequest
     */
    private $request;

    /**
     * @var Gs2RestSession
     */
    private $session;

    /**
     * MarkSeasonRewardReceivedByStampTaskTask constructor.
     * @param Gs2RestSession $session
     * @param MarkSeasonRewardReceivedByStampTaskRequest $request
     */
    public function __construct(
        Gs2RestSession $session,
        MarkSeasonRewardReceivedByStampTaskRequest $request
    ) {
        parent::__construct(
            $session,
            MarkSeasonRewardReceivedByStampTaskResult::class
        );
        $this->session = $session;
        $this->request = $request;
    }

    public function executeImpl(): PromiseInterface {

        $url = str_replace('{service}', "season-rating", str_replace('{region}', $this->session->getRegion(), Gs2RestSession::$endpointHost)) . "/stamp/reward/received/mark";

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

/**
 * GS2-SeasonRating API client
 *
 * @see https://docs.gs2.io/api_reference/season_rating/sdk/
 */
class Gs2SeasonRatingRestClient extends AbstractGs2Client {

	public function __construct(Gs2RestSession $session) {
		parent::__construct($session);
	}

    /**
     * List Namespaces
     *
     * @param DescribeNamespacesRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describenamespaces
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describenamespaces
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#createnamespace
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#createnamespace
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getnamespacestatus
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getnamespacestatus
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getnamespace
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getnamespace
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#updatenamespace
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#updatenamespace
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#deletenamespace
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#deletenamespace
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getserviceversion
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getserviceversion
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#dumpuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#dumpuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#checkdumpuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#checkdumpuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#cleanuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#cleanuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#checkcleanuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#checkcleanuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#prepareimportuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#prepareimportuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#importuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#importuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#checkimportuserdatabyuserid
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#checkimportuserdatabyuserid
     */
    public function checkImportUserDataByUserId (
            CheckImportUserDataByUserIdRequest $request
    ): CheckImportUserDataByUserIdResult {
        return $this->checkImportUserDataByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * List Match Sessions
     *
     * @param DescribeMatchSessionsRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describematchsessions
     */
    public function describeMatchSessionsAsync(
            DescribeMatchSessionsRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeMatchSessionsTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Match Sessions
     *
     * @param DescribeMatchSessionsRequest $request
     * @return DescribeMatchSessionsResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describematchsessions
     */
    public function describeMatchSessions (
            DescribeMatchSessionsRequest $request
    ): DescribeMatchSessionsResult {
        return $this->describeMatchSessionsAsync(
            $request
        )->wait();
    }

    /**
     * Create a MatchSession
     *
     * @param CreateMatchSessionRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#creatematchsession
     */
    public function createMatchSessionAsync(
            CreateMatchSessionRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CreateMatchSessionTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Create a MatchSession
     *
     * @param CreateMatchSessionRequest $request
     * @return CreateMatchSessionResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#creatematchsession
     */
    public function createMatchSession (
            CreateMatchSessionRequest $request
    ): CreateMatchSessionResult {
        return $this->createMatchSessionAsync(
            $request
        )->wait();
    }

    /**
     * Get MatchSession
     *
     * @param GetMatchSessionRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getmatchsession
     */
    public function getMatchSessionAsync(
            GetMatchSessionRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetMatchSessionTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get MatchSession
     *
     * @param GetMatchSessionRequest $request
     * @return GetMatchSessionResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getmatchsession
     */
    public function getMatchSession (
            GetMatchSessionRequest $request
    ): GetMatchSessionResult {
        return $this->getMatchSessionAsync(
            $request
        )->wait();
    }

    /**
     * Delete MatchSession
     *
     * @param DeleteMatchSessionRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#deletematchsession
     */
    public function deleteMatchSessionAsync(
            DeleteMatchSessionRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DeleteMatchSessionTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Delete MatchSession
     *
     * @param DeleteMatchSessionRequest $request
     * @return DeleteMatchSessionResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#deletematchsession
     */
    public function deleteMatchSession (
            DeleteMatchSessionRequest $request
    ): DeleteMatchSessionResult {
        return $this->deleteMatchSessionAsync(
            $request
        )->wait();
    }

    /**
     * List Season Model Masters
     *
     * @param DescribeSeasonModelMastersRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describeseasonmodelmasters
     */
    public function describeSeasonModelMastersAsync(
            DescribeSeasonModelMastersRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeSeasonModelMastersTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Season Model Masters
     *
     * @param DescribeSeasonModelMastersRequest $request
     * @return DescribeSeasonModelMastersResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describeseasonmodelmasters
     */
    public function describeSeasonModelMasters (
            DescribeSeasonModelMastersRequest $request
    ): DescribeSeasonModelMastersResult {
        return $this->describeSeasonModelMastersAsync(
            $request
        )->wait();
    }

    /**
     * Create Season Model Master
     *
     * @param CreateSeasonModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#createseasonmodelmaster
     */
    public function createSeasonModelMasterAsync(
            CreateSeasonModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CreateSeasonModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Create Season Model Master
     *
     * @param CreateSeasonModelMasterRequest $request
     * @return CreateSeasonModelMasterResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#createseasonmodelmaster
     */
    public function createSeasonModelMaster (
            CreateSeasonModelMasterRequest $request
    ): CreateSeasonModelMasterResult {
        return $this->createSeasonModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Get Season Model Master
     *
     * @param GetSeasonModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getseasonmodelmaster
     */
    public function getSeasonModelMasterAsync(
            GetSeasonModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetSeasonModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Season Model Master
     *
     * @param GetSeasonModelMasterRequest $request
     * @return GetSeasonModelMasterResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getseasonmodelmaster
     */
    public function getSeasonModelMaster (
            GetSeasonModelMasterRequest $request
    ): GetSeasonModelMasterResult {
        return $this->getSeasonModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update Season Model Master
     *
     * @param UpdateSeasonModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#updateseasonmodelmaster
     */
    public function updateSeasonModelMasterAsync(
            UpdateSeasonModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateSeasonModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update Season Model Master
     *
     * @param UpdateSeasonModelMasterRequest $request
     * @return UpdateSeasonModelMasterResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#updateseasonmodelmaster
     */
    public function updateSeasonModelMaster (
            UpdateSeasonModelMasterRequest $request
    ): UpdateSeasonModelMasterResult {
        return $this->updateSeasonModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Delete Season Model Master
     *
     * @param DeleteSeasonModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#deleteseasonmodelmaster
     */
    public function deleteSeasonModelMasterAsync(
            DeleteSeasonModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DeleteSeasonModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Delete Season Model Master
     *
     * @param DeleteSeasonModelMasterRequest $request
     * @return DeleteSeasonModelMasterResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#deleteseasonmodelmaster
     */
    public function deleteSeasonModelMaster (
            DeleteSeasonModelMasterRequest $request
    ): DeleteSeasonModelMasterResult {
        return $this->deleteSeasonModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * List Season Models
     *
     * @param DescribeSeasonModelsRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describeseasonmodels
     */
    public function describeSeasonModelsAsync(
            DescribeSeasonModelsRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeSeasonModelsTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Season Models
     *
     * @param DescribeSeasonModelsRequest $request
     * @return DescribeSeasonModelsResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describeseasonmodels
     */
    public function describeSeasonModels (
            DescribeSeasonModelsRequest $request
    ): DescribeSeasonModelsResult {
        return $this->describeSeasonModelsAsync(
            $request
        )->wait();
    }

    /**
     * Get Season Model
     *
     * @param GetSeasonModelRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getseasonmodel
     */
    public function getSeasonModelAsync(
            GetSeasonModelRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetSeasonModelTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get Season Model
     *
     * @param GetSeasonModelRequest $request
     * @return GetSeasonModelResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getseasonmodel
     */
    public function getSeasonModel (
            GetSeasonModelRequest $request
    ): GetSeasonModelResult {
        return $this->getSeasonModelAsync(
            $request
        )->wait();
    }

    /**
     * Export Model Master in a master data format that can be activated
     *
     * @param ExportMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#exportmaster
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
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#exportmaster
     */
    public function exportMaster (
            ExportMasterRequest $request
    ): ExportMasterResult {
        return $this->exportMasterAsync(
            $request
        )->wait();
    }

    /**
     * Get currently active Season Model master data
     *
     * @param GetCurrentSeasonModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getcurrentseasonmodelmaster
     */
    public function getCurrentSeasonModelMasterAsync(
            GetCurrentSeasonModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetCurrentSeasonModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get currently active Season Model master data
     *
     * @param GetCurrentSeasonModelMasterRequest $request
     * @return GetCurrentSeasonModelMasterResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getcurrentseasonmodelmaster
     */
    public function getCurrentSeasonModelMaster (
            GetCurrentSeasonModelMasterRequest $request
    ): GetCurrentSeasonModelMasterResult {
        return $this->getCurrentSeasonModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update currently active Season Model master data (3-phase version)
     *
     * @param PreUpdateCurrentSeasonModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#preupdatecurrentseasonmodelmaster
     */
    public function preUpdateCurrentSeasonModelMasterAsync(
            PreUpdateCurrentSeasonModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new PreUpdateCurrentSeasonModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update currently active Season Model master data (3-phase version)
     *
     * @param PreUpdateCurrentSeasonModelMasterRequest $request
     * @return PreUpdateCurrentSeasonModelMasterResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#preupdatecurrentseasonmodelmaster
     */
    public function preUpdateCurrentSeasonModelMaster (
            PreUpdateCurrentSeasonModelMasterRequest $request
    ): PreUpdateCurrentSeasonModelMasterResult {
        return $this->preUpdateCurrentSeasonModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update currently active Season Model master data
     *
     * @param UpdateCurrentSeasonModelMasterRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#updatecurrentseasonmodelmaster
     */
    public function updateCurrentSeasonModelMasterAsync(
            UpdateCurrentSeasonModelMasterRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateCurrentSeasonModelMasterTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update currently active Season Model master data
     *
     * @param UpdateCurrentSeasonModelMasterRequest $request
     * @return UpdateCurrentSeasonModelMasterResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#updatecurrentseasonmodelmaster
     */
    public function updateCurrentSeasonModelMaster (
            UpdateCurrentSeasonModelMasterRequest $request
    ): UpdateCurrentSeasonModelMasterResult {
        return $this->updateCurrentSeasonModelMasterAsync(
            $request
        )->wait();
    }

    /**
     * Update currently active Season Model master data from GitHub
     *
     * @param UpdateCurrentSeasonModelMasterFromGitHubRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#updatecurrentseasonmodelmasterfromgithub
     */
    public function updateCurrentSeasonModelMasterFromGitHubAsync(
            UpdateCurrentSeasonModelMasterFromGitHubRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new UpdateCurrentSeasonModelMasterFromGitHubTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Update currently active Season Model master data from GitHub
     *
     * @param UpdateCurrentSeasonModelMasterFromGitHubRequest $request
     * @return UpdateCurrentSeasonModelMasterFromGitHubResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#updatecurrentseasonmodelmasterfromgithub
     */
    public function updateCurrentSeasonModelMasterFromGitHub (
            UpdateCurrentSeasonModelMasterFromGitHubRequest $request
    ): UpdateCurrentSeasonModelMasterFromGitHubResult {
        return $this->updateCurrentSeasonModelMasterFromGitHubAsync(
            $request
        )->wait();
    }

    /**
     * Prepared ballot along with signatures
     *
     * @param GetBallotRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getballot
     */
    public function getBallotAsync(
            GetBallotRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetBallotTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Prepared ballot along with signatures
     *
     * @param GetBallotRequest $request
     * @return GetBallotResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getballot
     */
    public function getBallot (
            GetBallotRequest $request
    ): GetBallotResult {
        return $this->getBallotAsync(
            $request
        )->wait();
    }

    /**
     * Create ballot with signatures, specifying user ID
     *
     * @param GetBallotByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getballotbyuserid
     */
    public function getBallotByUserIdAsync(
            GetBallotByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetBallotByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Create ballot with signatures, specifying user ID
     *
     * @param GetBallotByUserIdRequest $request
     * @return GetBallotByUserIdResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getballotbyuserid
     */
    public function getBallotByUserId (
            GetBallotByUserIdRequest $request
    ): GetBallotByUserIdResult {
        return $this->getBallotByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Vote on match results
     *
     * @param VoteRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#vote-1
     */
    public function voteAsync(
            VoteRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new VoteTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Vote on match results
     *
     * @param VoteRequest $request
     * @return VoteResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#vote-1
     */
    public function vote (
            VoteRequest $request
    ): VoteResult {
        return $this->voteAsync(
            $request
        )->wait();
    }

    /**
     * Compile match results and vote
     *
     * @param VoteMultipleRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#votemultiple
     */
    public function voteMultipleAsync(
            VoteMultipleRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new VoteMultipleTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Compile match results and vote
     *
     * @param VoteMultipleRequest $request
     * @return VoteMultipleResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#votemultiple
     */
    public function voteMultiple (
            VoteMultipleRequest $request
    ): VoteMultipleResult {
        return $this->voteMultipleAsync(
            $request
        )->wait();
    }

    /**
     * Forced determination of voting status
     *
     * @param CommitVoteRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#commitvote
     */
    public function commitVoteAsync(
            CommitVoteRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new CommitVoteTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Forced determination of voting status
     *
     * @param CommitVoteRequest $request
     * @return CommitVoteResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#commitvote
     */
    public function commitVote (
            CommitVoteRequest $request
    ): CommitVoteResult {
        return $this->commitVoteAsync(
            $request
        )->wait();
    }

    /**
     * List Participations
     *
     * @param DescribeParticipationsRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describeparticipations
     */
    public function describeParticipationsAsync(
            DescribeParticipationsRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeParticipationsTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Participations
     *
     * @param DescribeParticipationsRequest $request
     * @return DescribeParticipationsResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describeparticipations
     */
    public function describeParticipations (
            DescribeParticipationsRequest $request
    ): DescribeParticipationsResult {
        return $this->describeParticipationsAsync(
            $request
        )->wait();
    }

    /**
     * List Participations by User ID
     *
     * @param DescribeParticipationsByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describeparticipationsbyuserid
     */
    public function describeParticipationsByUserIdAsync(
            DescribeParticipationsByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeParticipationsByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Participations by User ID
     *
     * @param DescribeParticipationsByUserIdRequest $request
     * @return DescribeParticipationsByUserIdResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describeparticipationsbyuserid
     */
    public function describeParticipationsByUserId (
            DescribeParticipationsByUserIdRequest $request
    ): DescribeParticipationsByUserIdResult {
        return $this->describeParticipationsByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Get a Participation
     *
     * @param GetParticipationRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getparticipation
     */
    public function getParticipationAsync(
            GetParticipationRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetParticipationTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get a Participation
     *
     * @param GetParticipationRequest $request
     * @return GetParticipationResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getparticipation
     */
    public function getParticipation (
            GetParticipationRequest $request
    ): GetParticipationResult {
        return $this->getParticipationAsync(
            $request
        )->wait();
    }

    /**
     * Get a Participation by User ID
     *
     * @param GetParticipationByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getparticipationbyuserid
     */
    public function getParticipationByUserIdAsync(
            GetParticipationByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetParticipationByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get a Participation by User ID
     *
     * @param GetParticipationByUserIdRequest $request
     * @return GetParticipationByUserIdResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getparticipationbyuserid
     */
    public function getParticipationByUserId (
            GetParticipationByUserIdRequest $request
    ): GetParticipationByUserIdResult {
        return $this->getParticipationByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * List Received Season Rewards
     *
     * @param DescribeReceivedSeasonRewardsRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describereceivedseasonrewards
     */
    public function describeReceivedSeasonRewardsAsync(
            DescribeReceivedSeasonRewardsRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeReceivedSeasonRewardsTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Received Season Rewards
     *
     * @param DescribeReceivedSeasonRewardsRequest $request
     * @return DescribeReceivedSeasonRewardsResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describereceivedseasonrewards
     */
    public function describeReceivedSeasonRewards (
            DescribeReceivedSeasonRewardsRequest $request
    ): DescribeReceivedSeasonRewardsResult {
        return $this->describeReceivedSeasonRewardsAsync(
            $request
        )->wait();
    }

    /**
     * List Received Season Rewards by User ID
     *
     * @param DescribeReceivedSeasonRewardsByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describereceivedseasonrewardsbyuserid
     */
    public function describeReceivedSeasonRewardsByUserIdAsync(
            DescribeReceivedSeasonRewardsByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new DescribeReceivedSeasonRewardsByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * List Received Season Rewards by User ID
     *
     * @param DescribeReceivedSeasonRewardsByUserIdRequest $request
     * @return DescribeReceivedSeasonRewardsByUserIdResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#describereceivedseasonrewardsbyuserid
     */
    public function describeReceivedSeasonRewardsByUserId (
            DescribeReceivedSeasonRewardsByUserIdRequest $request
    ): DescribeReceivedSeasonRewardsByUserIdResult {
        return $this->describeReceivedSeasonRewardsByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Get a Received Season Reward
     *
     * @param GetReceivedSeasonRewardRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getreceivedseasonreward
     */
    public function getReceivedSeasonRewardAsync(
            GetReceivedSeasonRewardRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetReceivedSeasonRewardTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get a Received Season Reward
     *
     * @param GetReceivedSeasonRewardRequest $request
     * @return GetReceivedSeasonRewardResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getreceivedseasonreward
     */
    public function getReceivedSeasonReward (
            GetReceivedSeasonRewardRequest $request
    ): GetReceivedSeasonRewardResult {
        return $this->getReceivedSeasonRewardAsync(
            $request
        )->wait();
    }

    /**
     * Get a Received Season Reward by User ID
     *
     * @param GetReceivedSeasonRewardByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getreceivedseasonrewardbyuserid
     */
    public function getReceivedSeasonRewardByUserIdAsync(
            GetReceivedSeasonRewardByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new GetReceivedSeasonRewardByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Get a Received Season Reward by User ID
     *
     * @param GetReceivedSeasonRewardByUserIdRequest $request
     * @return GetReceivedSeasonRewardByUserIdResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#getreceivedseasonrewardbyuserid
     */
    public function getReceivedSeasonRewardByUserId (
            GetReceivedSeasonRewardByUserIdRequest $request
    ): GetReceivedSeasonRewardByUserIdResult {
        return $this->getReceivedSeasonRewardByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Receive a Season Reward
     *
     * @param ReceiveSeasonRewardRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#receiveseasonreward
     */
    public function receiveSeasonRewardAsync(
            ReceiveSeasonRewardRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new ReceiveSeasonRewardTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Receive a Season Reward
     *
     * @param ReceiveSeasonRewardRequest $request
     * @return ReceiveSeasonRewardResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#receiveseasonreward
     */
    public function receiveSeasonReward (
            ReceiveSeasonRewardRequest $request
    ): ReceiveSeasonRewardResult {
        return $this->receiveSeasonRewardAsync(
            $request
        )->wait();
    }

    /**
     * Receive a Season Reward by User ID
     *
     * @param ReceiveSeasonRewardByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#receiveseasonrewardbyuserid
     */
    public function receiveSeasonRewardByUserIdAsync(
            ReceiveSeasonRewardByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new ReceiveSeasonRewardByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Receive a Season Reward by User ID
     *
     * @param ReceiveSeasonRewardByUserIdRequest $request
     * @return ReceiveSeasonRewardByUserIdResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#receiveseasonrewardbyuserid
     */
    public function receiveSeasonRewardByUserId (
            ReceiveSeasonRewardByUserIdRequest $request
    ): ReceiveSeasonRewardByUserIdResult {
        return $this->receiveSeasonRewardByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Record a Season Reward as received by User ID
     *
     * @param MarkSeasonRewardReceivedByUserIdRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#markseasonrewardreceivedbyuserid
     */
    public function markSeasonRewardReceivedByUserIdAsync(
            MarkSeasonRewardReceivedByUserIdRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new MarkSeasonRewardReceivedByUserIdTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Record a Season Reward as received by User ID
     *
     * @param MarkSeasonRewardReceivedByUserIdRequest $request
     * @return MarkSeasonRewardReceivedByUserIdResult
     * @see https://docs.gs2.io/api_reference/season_rating/sdk/#markseasonrewardreceivedbyuserid
     */
    public function markSeasonRewardReceivedByUserId (
            MarkSeasonRewardReceivedByUserIdRequest $request
    ): MarkSeasonRewardReceivedByUserIdResult {
        return $this->markSeasonRewardReceivedByUserIdAsync(
            $request
        )->wait();
    }

    /**
     * Execute recording a Season Reward as received as a consume action
     *
     * @param MarkSeasonRewardReceivedByStampTaskRequest $request
     * @return PromiseInterface
     * @see https://docs.gs2.io/api_reference/season_rating/stamp_sheet/#gs2seasonratingmarkseasonrewardreceivedbyuserid
     */
    public function markSeasonRewardReceivedByStampTaskAsync(
            MarkSeasonRewardReceivedByStampTaskRequest $request
    ): PromiseInterface {
        /** @noinspection PhpParamsInspection */
        $task = new MarkSeasonRewardReceivedByStampTaskTask(
            $this->session,
            $request
        );
        return $this->session->execute($task);
    }

    /**
     * Execute recording a Season Reward as received as a consume action
     *
     * @param MarkSeasonRewardReceivedByStampTaskRequest $request
     * @return MarkSeasonRewardReceivedByStampTaskResult
     * @see https://docs.gs2.io/api_reference/season_rating/stamp_sheet/#gs2seasonratingmarkseasonrewardreceivedbyuserid
     */
    public function markSeasonRewardReceivedByStampTask (
            MarkSeasonRewardReceivedByStampTaskRequest $request
    ): MarkSeasonRewardReceivedByStampTaskResult {
        return $this->markSeasonRewardReceivedByStampTaskAsync(
            $request
        )->wait();
    }
}