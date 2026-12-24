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

namespace Gs2\Account\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for getRevocationResult: Get Authorization Revocation Result
 *
 * @see https://docs.gs2.io/api_reference/account/sdk/#getrevocationresult
 */
class GetRevocationResultRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Schedule key */
    private $scheduleKey;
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
     * @return GetRevocationResultRequest
     */
	public function withNamespaceName(?string $namespaceName): GetRevocationResultRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null Schedule key */
	public function getScheduleKey(): ?string {
		return $this->scheduleKey;
	}
    /** @param string|null $scheduleKey Schedule key */
	public function setScheduleKey(?string $scheduleKey) {
		$this->scheduleKey = $scheduleKey;
	}
    /**
     * @param string|null $scheduleKey Schedule key
     * @return GetRevocationResultRequest
     */
	public function withScheduleKey(?string $scheduleKey): GetRevocationResultRequest {
		$this->scheduleKey = $scheduleKey;
		return $this;
	}

    public static function fromJson(?array $data): ?GetRevocationResultRequest {
        if ($data === null) {
            return null;
        }
        return (new GetRevocationResultRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withScheduleKey(array_key_exists('scheduleKey', $data) && $data['scheduleKey'] !== null ? $data['scheduleKey'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "scheduleKey" => $this->getScheduleKey(),
        );
    }
}