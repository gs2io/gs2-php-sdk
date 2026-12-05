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

namespace Gs2\Exchange\Request;

use Gs2\Core\Control\Gs2BasicRequest;
use Gs2\Exchange\Model\Config;
use Gs2\Exchange\Model\AcquireAction;
use Gs2\Exchange\Model\Await;

/**
 * Request for restoreAwaitByUserId: Restore a deleted Exchange Await by User ID
 *
 * @see https://docs.gs2.io/api_reference/exchange/sdk/#restoreawaitbyuserid
 */
class RestoreAwaitByUserIdRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $userId;
    /** @var Await Exchange Await to restore (the await as it was before it was deleted) */
    private $exchangeAwait;
    /** @var string Time offset token */
    private $timeOffsetToken;
    /** @var string */
    private $duplicationAvoider;
    /** @return string|null Namespace name */
	public function getNamespaceName(): ?string {
		return $this->namespaceName;
	}
    /** @param string|null $namespaceName Namespace name */
	public function setNamespaceName(?string $namespaceName) {
		$this->namespaceName = $namespaceName;
	}
    /**
     * @param string|null $namespaceName Namespace name
     * @return RestoreAwaitByUserIdRequest
     */
	public function withNamespaceName(?string $namespaceName): RestoreAwaitByUserIdRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null User ID */
	public function getUserId(): ?string {
		return $this->userId;
	}
    /** @param string|null $userId User ID */
	public function setUserId(?string $userId) {
		$this->userId = $userId;
	}
    /**
     * @param string|null $userId User ID
     * @return RestoreAwaitByUserIdRequest
     */
	public function withUserId(?string $userId): RestoreAwaitByUserIdRequest {
		$this->userId = $userId;
		return $this;
	}
    /** @return Await|null Exchange Await to restore (the await as it was before it was deleted) */
	public function getExchangeAwait(): ?Await {
		return $this->exchangeAwait;
	}
    /** @param Await|null $exchangeAwait Exchange Await to restore (the await as it was before it was deleted) */
	public function setExchangeAwait(?Await $exchangeAwait) {
		$this->exchangeAwait = $exchangeAwait;
	}
    /**
     * @param Await|null $exchangeAwait Exchange Await to restore (the await as it was before it was deleted)
     * @return RestoreAwaitByUserIdRequest
     */
	public function withExchangeAwait(?Await $exchangeAwait): RestoreAwaitByUserIdRequest {
		$this->exchangeAwait = $exchangeAwait;
		return $this;
	}
    /** @return string|null Time offset token */
	public function getTimeOffsetToken(): ?string {
		return $this->timeOffsetToken;
	}
    /** @param string|null $timeOffsetToken Time offset token */
	public function setTimeOffsetToken(?string $timeOffsetToken) {
		$this->timeOffsetToken = $timeOffsetToken;
	}
    /**
     * @param string|null $timeOffsetToken Time offset token
     * @return RestoreAwaitByUserIdRequest
     */
	public function withTimeOffsetToken(?string $timeOffsetToken): RestoreAwaitByUserIdRequest {
		$this->timeOffsetToken = $timeOffsetToken;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): RestoreAwaitByUserIdRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?RestoreAwaitByUserIdRequest {
        if ($data === null) {
            return null;
        }
        return (new RestoreAwaitByUserIdRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withExchangeAwait(array_key_exists('exchangeAwait', $data) && $data['exchangeAwait'] !== null ? Await::fromJson($data['exchangeAwait']) : null)
            ->withTimeOffsetToken(array_key_exists('timeOffsetToken', $data) && $data['timeOffsetToken'] !== null ? $data['timeOffsetToken'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "userId" => $this->getUserId(),
            "exchangeAwait" => $this->getExchangeAwait() !== null ? $this->getExchangeAwait()->toJson() : null,
            "timeOffsetToken" => $this->getTimeOffsetToken(),
        );
    }
}