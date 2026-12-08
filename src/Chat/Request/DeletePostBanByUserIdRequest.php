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

namespace Gs2\Chat\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for deletePostBanByUserId: Delete a Post Ban by User ID
 *
 * @see https://docs.gs2.io/api_reference/chat/sdk/#deletepostbanbyuserid
 */
class DeletePostBanByUserIdRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $userId;
    /** @var string Post Ban Name */
    private $postBanName;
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
     * @return DeletePostBanByUserIdRequest
     */
	public function withNamespaceName(?string $namespaceName): DeletePostBanByUserIdRequest {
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
     * @return DeletePostBanByUserIdRequest
     */
	public function withUserId(?string $userId): DeletePostBanByUserIdRequest {
		$this->userId = $userId;
		return $this;
	}
    /** @return string|null Post Ban Name */
	public function getPostBanName(): ?string {
		return $this->postBanName;
	}
    /** @param string|null $postBanName Post Ban Name */
	public function setPostBanName(?string $postBanName) {
		$this->postBanName = $postBanName;
	}
    /**
     * @param string|null $postBanName Post Ban Name
     * @return DeletePostBanByUserIdRequest
     */
	public function withPostBanName(?string $postBanName): DeletePostBanByUserIdRequest {
		$this->postBanName = $postBanName;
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
     * @return DeletePostBanByUserIdRequest
     */
	public function withTimeOffsetToken(?string $timeOffsetToken): DeletePostBanByUserIdRequest {
		$this->timeOffsetToken = $timeOffsetToken;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): DeletePostBanByUserIdRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?DeletePostBanByUserIdRequest {
        if ($data === null) {
            return null;
        }
        return (new DeletePostBanByUserIdRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withUserId(array_key_exists('userId', $data) && $data['userId'] !== null ? $data['userId'] : null)
            ->withPostBanName(array_key_exists('postBanName', $data) && $data['postBanName'] !== null ? $data['postBanName'] : null)
            ->withTimeOffsetToken(array_key_exists('timeOffsetToken', $data) && $data['timeOffsetToken'] !== null ? $data['timeOffsetToken'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "userId" => $this->getUserId(),
            "postBanName" => $this->getPostBanName(),
            "timeOffsetToken" => $this->getTimeOffsetToken(),
        );
    }
}