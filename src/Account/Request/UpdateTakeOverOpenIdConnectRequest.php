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
 * Request for updateTakeOverOpenIdConnect: Provide the authorization code for OpenID Connect Takeover Information
 *
 * @see https://docs.gs2.io/api_reference/account/sdk/#updatetakeoveropenidconnect
 */
class UpdateTakeOverOpenIdConnectRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string User ID */
    private $accessToken;
    /** @var int Slot Number */
    private $type;
    /** @var string OpenID Connect ID Token */
    private $idToken;
    /** @var string Authorization code */
    private $authorizationCode;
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
     * @return UpdateTakeOverOpenIdConnectRequest
     */
	public function withNamespaceName(?string $namespaceName): UpdateTakeOverOpenIdConnectRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null User ID */
	public function getAccessToken(): ?string {
		return $this->accessToken;
	}
    /** @param string|null $accessToken User ID */
	public function setAccessToken(?string $accessToken) {
		$this->accessToken = $accessToken;
	}
    /**
     * @param string|null $accessToken User ID
     * @return UpdateTakeOverOpenIdConnectRequest
     */
	public function withAccessToken(?string $accessToken): UpdateTakeOverOpenIdConnectRequest {
		$this->accessToken = $accessToken;
		return $this;
	}
    /** @return int|null Slot Number */
	public function getType(): ?int {
		return $this->type;
	}
    /** @param int|null $type Slot Number */
	public function setType(?int $type) {
		$this->type = $type;
	}
    /**
     * @param int|null $type Slot Number
     * @return UpdateTakeOverOpenIdConnectRequest
     */
	public function withType(?int $type): UpdateTakeOverOpenIdConnectRequest {
		$this->type = $type;
		return $this;
	}
    /** @return string|null OpenID Connect ID Token */
	public function getIdToken(): ?string {
		return $this->idToken;
	}
    /** @param string|null $idToken OpenID Connect ID Token */
	public function setIdToken(?string $idToken) {
		$this->idToken = $idToken;
	}
    /**
     * @param string|null $idToken OpenID Connect ID Token
     * @return UpdateTakeOverOpenIdConnectRequest
     */
	public function withIdToken(?string $idToken): UpdateTakeOverOpenIdConnectRequest {
		$this->idToken = $idToken;
		return $this;
	}
    /** @return string|null Authorization code */
	public function getAuthorizationCode(): ?string {
		return $this->authorizationCode;
	}
    /** @param string|null $authorizationCode Authorization code */
	public function setAuthorizationCode(?string $authorizationCode) {
		$this->authorizationCode = $authorizationCode;
	}
    /**
     * @param string|null $authorizationCode Authorization code
     * @return UpdateTakeOverOpenIdConnectRequest
     */
	public function withAuthorizationCode(?string $authorizationCode): UpdateTakeOverOpenIdConnectRequest {
		$this->authorizationCode = $authorizationCode;
		return $this;
	}

	public function getDuplicationAvoider(): ?string {
		return $this->duplicationAvoider;
	}

	public function setDuplicationAvoider(?string $duplicationAvoider) {
		$this->duplicationAvoider = $duplicationAvoider;
	}

	public function withDuplicationAvoider(?string $duplicationAvoider): UpdateTakeOverOpenIdConnectRequest {
		$this->duplicationAvoider = $duplicationAvoider;
		return $this;
	}

    public static function fromJson(?array $data): ?UpdateTakeOverOpenIdConnectRequest {
        if ($data === null) {
            return null;
        }
        return (new UpdateTakeOverOpenIdConnectRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withAccessToken(array_key_exists('accessToken', $data) && $data['accessToken'] !== null ? $data['accessToken'] : null)
            ->withType(array_key_exists('type', $data) && $data['type'] !== null ? $data['type'] : null)
            ->withIdToken(array_key_exists('idToken', $data) && $data['idToken'] !== null ? $data['idToken'] : null)
            ->withAuthorizationCode(array_key_exists('authorizationCode', $data) && $data['authorizationCode'] !== null ? $data['authorizationCode'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "accessToken" => $this->getAccessToken(),
            "type" => $this->getType(),
            "idToken" => $this->getIdToken(),
            "authorizationCode" => $this->getAuthorizationCode(),
        );
    }
}